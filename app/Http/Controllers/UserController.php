<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use RedSky\Framework\Http\Request;
use RedSky\Framework\Http\Response;
use RedSky\Framework\Foundation\Application;
use RedSky\Framework\Security\Jwt\JwtService;

use App\Models\User;

class UserController
{
    /**
     * Display all users.
     */
    public function index()
    {
        try {
            $users = User::all();

            return Response::json([
                'status' => 'success',
                'data' => $users,
            ], 200);

        } catch (\Throwable $e) {
            return Response::json([
                'status' => 'error',
                'message' => 'Error al obtener usuarios',
            ], 500);
        }
    }

    /**
     * Display the specified user.
     */
    public function show($id)
    {
        try {
            $user = User::find($id);

            if (!$user) {
                return Response::json([
                    'status' => 'error',
                    'message' => 'Usuario no encontrado',
                ], 404);
            }

            return Response::json([
                'status' => 'success',
                'data' => $user,
            ], 200);

        } catch (\Throwable $e) {
            return Response::json([
                'status' => 'error',
                'message' => 'Error al obtener usuario',
            ], 500);
        }
    }

    /**
     * Store a newly created user.
     */
    public function store()
    {
        try {
            $request = Request::capture();
            $data = $request->all();

            $errors = $this->validateUserData($data, true);

            if (!empty($errors)) {
                return Response::json([
                    'status' => 'error',
                    'message' => 'Errores de validación',
                    'errors' => $errors,
                ], 422);
            }

            $attributes = [
                'name' => trim($data['name']),
                'email' => trim($data['email']),
                'password_hash' => password_hash(
                    $data['password'],
                    PASSWORD_DEFAULT
                ),
            ];

            $user = User::create($attributes);

            return Response::json([
                'status' => 'success',
                'message' => 'Usuario creado correctamente',
                'data' => $user,
            ], 201);

        } catch (\Throwable $e) {
            return Response::json([
                'status' => 'error',
                'message' => 'Error al crear usuario',
            ], 500);
        }
    }

    /**
     * Update the specified user.
     */
    public function update($id)
    {
        try {
            $request = Request::capture();
            $data = $request->all();

            $user = User::find($id);

            if (!$user) {
                return Response::json([
                    'status' => 'error',
                    'message' => 'Usuario no encontrado',
                ], 404);
            }

            $errors = $this->validateUserData($data, false);

            if (!empty($errors)) {
                return Response::json([
                    'status' => 'error',
                    'message' => 'Errores de validación',
                    'errors' => $errors,
                ], 422);
            }

            $attributes = [];

            if (array_key_exists('name', $data)) {
                $attributes['name'] = trim($data['name']);
            }

            if (array_key_exists('email', $data)) {
                $attributes['email'] = trim($data['email']);
            }

            if (
                array_key_exists('password', $data) &&
                $data['password'] !== ''
            ) {
                $attributes['password_hash'] = password_hash(
                    $data['password'],
                    PASSWORD_DEFAULT
                );
            }

            if (!empty($attributes) && !$user->update($attributes)) {
                return Response::json([
                    'status' => 'error',
                    'message' => 'No se pudo actualizar el usuario',
                ], 500);
            }

            return Response::json([
                'status' => 'success',
                'message' => 'Usuario actualizado correctamente',
                'data' => $user,
            ], 200);

        } catch (\Throwable $e) {
            return Response::json([
                'status' => 'error',
                'message' => 'Error al actualizar usuario',
            ], 500);
        }
    }

    /**
     * Delete the specified user.
     */
    public function delete($id)
    {
        try {
            $user = User::find($id);

            if (!$user) {
                return Response::json([
                    'status' => 'error',
                    'message' => 'Usuario no encontrado',
                ], 404);
            }

            if (!$user->delete()) {
                return Response::json([
                    'status' => 'error',
                    'message' => 'No se pudo eliminar el usuario',
                ], 500);
            }

            return Response::json([
                'status' => 'success',
                'message' => 'Usuario eliminado correctamente',
            ], 200);

        } catch (\Throwable $e) {
            return Response::json([
                'status' => 'error',
                'message' => 'Error al eliminar usuario',
            ], 500);
        }
    }

    /**
     * Authenticate a user and generate a JWT.
     */
    public function login()
    {
        try {
            $request = Request::capture();
            $data = $request->all();

            $errors = [];

            if (
                !isset($data['email']) ||
                !is_string($data['email']) ||
                trim($data['email']) === ''
            ) {
                $errors['email'][] = 'El email es obligatorio';
            } elseif (!filter_var(trim($data['email']), FILTER_VALIDATE_EMAIL)) {
                $errors['email'][] = 'El email no es válido';
            }

            if (
                !isset($data['password']) ||
                !is_string($data['password']) ||
                $data['password'] === ''
            ) {
                $errors['password'][] = 'El password es obligatorio';
            }

            if (!empty($errors)) {
                return Response::json([
                    'status' => 'error',
                    'message' => 'Errores de validación',
                    'errors' => $errors,
                ], 422);
            }

            $user = User::where(
                'email',
                trim($data['email'])
            )->first();

            if (
                !$user ||
                !password_verify(
                    $data['password'],
                    $user->password_hash
                )
            ) {
                return Response::json([
                    'status' => 'error',
                    'message' => 'Credenciales incorrectas',
                ], 401);
            }

            $container = Application::getInstance()->container();

            $jwt = $container->make(JwtService::class);

            $token = $jwt->encode([
                'sub' => $user->id,
                'email' => $user->email,
            ]);

            return Response::json([
                'status' => 'success',
                'message' => 'Login exitoso',
                'data' => [
                    'token' => $token,
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                    ],
                ],
            ], 200);

        } catch (\Throwable $e) {
            return Response::json([
                'status' => 'error',
                'message' => 'Error interno del servidor',
            ], 500);
        }
    }

    /**
     * Validate user data.
     */
    protected function validateUserData(
        array $data,
        bool $creating
    ): array {
        $errors = [];

        $fields = [
            'name' => [
                'label' => 'El nombre',
                'required' => true,
                'max' => 255,
            ],
            'email' => [
                'label' => 'El email',
                'required' => true,
                'max' => 255,
            ],
            'password' => [
                'label' => 'El password',
                'required' => $creating,
                'max' => 255,
            ],
        ];

        foreach ($fields as $field => $rules) {
            if (!array_key_exists($field, $data)) {
                if ($rules['required']) {
                    $errors[$field][] =
                        $rules['label'] . ' es obligatorio';
                }

                continue;
            }

            $value = $data[$field];

            if ($value === null || $value === '') {
                if ($rules['required']) {
                    $errors[$field][] =
                        $rules['label'] . ' es obligatorio';
                }

                continue;
            }

            if (!is_string($value)) {
                $errors[$field][] =
                    $rules['label'] . ' debe ser texto';

                continue;
            }

            $value = trim($value);

            if ($rules['required'] && $value === '') {
                $errors[$field][] =
                    $rules['label'] . ' es obligatorio';

                continue;
            }

            if (mb_strlen($value) > $rules['max']) {
                $errors[$field][] =
                    $rules['label'] . ' no debe superar ' .
                    $rules['max'] . ' caracteres';
            }

            if (
                $field === 'email' &&
                !filter_var($value, FILTER_VALIDATE_EMAIL)
            ) {
                $errors[$field][] = 'El email no es válido';
            }

            if (
                $field === 'password' &&
                mb_strlen($value) < 8
            ) {
                $errors[$field][] =
                    'El password debe tener al menos 8 caracteres';
            }
        }

        return $errors;
    }
}

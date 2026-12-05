<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use RedSky\Framework\Http\Request;
use RedSky\Framework\Http\Response;
use RedSky\Framework\Foundation\Application;
use RedSky\Framework\Security\Jwt\JwtService;

use App\Models\RentalCustomer;

class RentalCustomersController
{
    /**
     * Display all rental customers.
     */
    public function index()
    {
        try {
            $customers = RentalCustomer::all();

            return Response::json([
                'status' => 'success',
                'data' => $customers,
            ], 200);

         } catch (\Throwable $e) {
            //echo $e->getMessage();
            //die();
            error_log('RentalCustomersController::index()');
            error_log($e->getMessage());
            error_log($e->getFile() . ':' . $e->getLine());
            
            return Response::json([
                'status' => 'error',
                'message' => 'Error al obtener los clientes',
            ], 500);
            
        }
    }

    /**
     * Store a newly created rental customer.
     */
    public function store()
    {
        try {
            $request = Request::capture();
            $data = $request->all();

            $errors = $this->validateCustomerData($data, true);

            if (!empty($errors)) {
                return Response::json([
                    'status' => 'error',
                    'message' => 'Errores de validación',
                    'errors' => $errors,
                ], 422);
            }

            $customer = RentalCustomer::create(
                $this->customerAttributes($data)
            );

            return Response::json([
                'status' => 'success',
                'message' => 'Cliente registrado correctamente',
                'data' => $customer,
            ], 201);

        } catch (\Throwable $e) {
            return Response::json([
                'status' => 'error',
                'message' => 'Error al registrar el cliente',
            ], 500);
        }
    }

    /**
     * Display the specified rental customer.
     */
    public function show($id)
    {
        try {
            $customer = RentalCustomer::find($id);

            if (!$customer) {
                return Response::json([
                    'status' => 'error',
                    'message' => 'Cliente no encontrado',
                ], 404);
            }

            return Response::json([
                'status' => 'success',
                'data' => $customer,
            ], 200);

        } catch (\Throwable $e) {
            return Response::json([
                'status' => 'error',
                'message' => 'Error al obtener el cliente',
            ], 500);
        }
    }

    /**
     * Update the specified rental customer.
     */
    public function update($id)
    {
        try {
            $request = Request::capture();
            $data = $request->all();

            $customer = RentalCustomer::find($id);

            if (!$customer) {
                return Response::json([
                    'status' => 'error',
                    'message' => 'Cliente no encontrado',
                ], 404);
            }

            $errors = $this->validateCustomerData($data, false);

            if (!empty($errors)) {
                return Response::json([
                    'status' => 'error',
                    'message' => 'Errores de validación',
                    'errors' => $errors,
                ], 422);
            }

            $attributes = $this->customerAttributes($data);

            if (!$customer->update($attributes)) {
                return Response::json([
                    'status' => 'error',
                    'message' => 'No se pudo actualizar el cliente',
                ], 500);
            }

            return Response::json([
                'status' => 'success',
                'message' => 'Cliente actualizado correctamente',
                'data' => $customer,
            ], 200);

        } catch (\Throwable $e) {
            return Response::json([
                'status' => 'error',
                'message' => 'Error al actualizar el cliente',
            ], 500);
        }
    }

    /**
     * Remove the specified rental customer.
     */
    public function destroy($id)
    {
        try {
            $customer = RentalCustomer::find($id);

            if (!$customer) {
                return Response::json([
                    'status' => 'error',
                    'message' => 'Cliente no encontrado',
                ], 404);
            }

            if (!$customer->delete()) {
                return Response::json([
                    'status' => 'error',
                    'message' => 'No se pudo eliminar el cliente',
                ], 500);
            }

            return Response::json([
                'status' => 'success',
                'message' => 'Cliente eliminado correctamente',
            ], 200);

        } catch (\Throwable $e) {
            return Response::json([
                'status' => 'error',
                'message' => 'Error al eliminar el cliente',
            ], 500);
        }
    }

    /**
     * Validate rental customer data.
     */
    protected function validateCustomerData(
        array $data,
        bool $creating
    ): array {
        $errors = [];

        $fields = [
            'first_name' => [
                'label' => 'El nombre',
                'required' => true,
                'max' => 80,
            ],
            'last_name' => [
                'label' => 'El apellido',
                'required' => true,
                'max' => 80,
            ],
            'email' => [
                'label' => 'El email',
                'required' => true,
                'max' => 150,
            ],
            'phone' => [
                'label' => 'El teléfono',
                'required' => false,
                'max' => 25,
            ],
            'personal_id' => [
                'label' => 'La identificación personal',
                'required' => false,
                'max' => 50,
            ],
            'address' => [
                'label' => 'La dirección',
                'required' => false,
                'max' => 255,
            ],
            'city' => [
                'label' => 'La ciudad',
                'required' => false,
                'max' => 100,
            ],
            'country' => [
                'label' => 'El país',
                'required' => false,
                'max' => 100,
            ],
        ];

        foreach ($fields as $field => $rules) {
            if (!array_key_exists($field, $data)) {
                if ($creating && $rules['required']) {
                    $errors[$field][] =
                        $rules['label'] . ' es obligatorio';
                }

                continue;
            }

            $value = $data[$field];

            if ($value === null || $value === '') {
                if ($creating && $rules['required']) {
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
        }

        return $errors;
    }

    /**
     * Extract allowed customer attributes.
     */
    protected function customerAttributes(array $data): array
    {
        $fields = [
            'first_name',
            'last_name',
            'email',
            'phone',
            'personal_id',
            'address',
            'city',
            'country',
        ];

        $attributes = [];

        foreach ($fields as $field) {
            if (array_key_exists($field, $data)) {
                $value = $data[$field];

                $attributes[$field] = is_string($value)
                    ? trim($value)
                    : $value;
            }
        }

        return $attributes;
    }
}

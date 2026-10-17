<?php

use RedSky\Framework\Routing\Route;
use RedSky\Framework\Http\Response;
use App\Http\Controllers\EBibleController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return Response::json([
        'message' => 'Home working'
    ]);
});

Route::get('/test', function () {
    return Response::json([
        'message' => 'Test route working'
    ]);
});

/*
Route::get('/users', function () {
    return Response::json([
        'data' => [
            ['id' => 1, 'name' => 'Julio'],
            ['id' => 2, 'name' => 'Ana'],
        ]
    ]);
});
*/

Route::get('/prueba123456', function () {
    return 'FUNCIONA';
});

Route::get('/ebible/{book}/{chapter}', [EBibleController::class, 'show']);

Route::get('/test-env', function () {
    return response()->json([
        'app_env' => env('APP_ENV', 'not-defined'),
        'session_enabled' => env('SESSION_ENABLED', 'not-defined'),
    ]);
});

Route::get('/test-helpers', function () {
    return response()->json([
        'request_helper' => request() instanceof \RedSky\Framework\Http\Request,
        'response_helper' => response() instanceof \RedSky\Framework\Http\ResponseFactory,
        'method' => request()->method(),
    ]);
});

Route::get('/test-request-instance', function () {
    $first = request();

    $second = app()->container()->make(
        \RedSky\Framework\Http\Request::class
    );

    return response()->json([
        'same_instance' => $first === $second,
        'method' => $first->method(),
        'path' => $first->path(),
    ]);
});
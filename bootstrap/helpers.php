<?php
declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| Auth Helper
|--------------------------------------------------------------------------
*/

if (!function_exists('auth')) {
    function auth(): \App\Http\Controllers\Auth\AuthController
    {
        return app(\App\Http\Controllers\Auth\AuthController::class);
    }
}

/*
|--------------------------------------------------------------------------
| Old Input Helper (for forms later)
|--------------------------------------------------------------------------
*/

if (!function_exists('old')) {
    function old(string $key, mixed $default = null): mixed
    {
        return $_SESSION['_old'][$key] ?? $default;
    }
}

/*
|--------------------------------------------------------------------------
| CSRF Helper (placeholder for future middleware integration)
|--------------------------------------------------------------------------
*/

if (!function_exists('csrf_token')) {
    function csrf_token(): ?string
    {
        return $_SESSION['_csrf'] ?? null;
    }
}
<?php

declare(strict_types=1);

use RedSky\Framework\Foundation\Application;
use RedSky\Framework\Routing\Router;
use RedSky\Framework\Routing\Route;
use RedSky\Framework\Config\Repository;
use RedSky\Framework\Database\Connection\Connection;
use RedSky\Framework\Database\Model;

/*
|--------------------------------------------------------------------------
| Create Application
|--------------------------------------------------------------------------
*/
$app = Application::getInstance();
//$app = new Application();
$container = $app->container();

/*
|--------------------------------------------------------------------------
| SINGLE ROUTER (ONLY ONE INSTANCE)
|--------------------------------------------------------------------------
*/

//$router = new Router();

//$container->instance(Router::class, $router);

//Route::setRouter($router);

/*
|--------------------------------------------------------------------------
| Config
|--------------------------------------------------------------------------
*/

$config = [];

foreach (glob(__DIR__ . '/../config/*.php') as $file) {
    $key = basename($file, '.php');
    $value = require $file;

    if (!is_array($value)) {
        throw new RuntimeException("Invalid config file: {$file}");
    }

    $config[$key] = $value;
}

$container->singleton('config', fn () => new Repository($config));

/*
|--------------------------------------------------------------------------
| JwtService
|--------------------------------------------------------------------------
*/
$container->singleton(
    \RedSky\Framework\Security\Jwt\JwtService::class,
    function ($container) {
        $config = $container->make('config');

        return new \RedSky\Framework\Security\Jwt\JwtService(
            $config->get('jwt', [])
        );
    }
);

/*
|--------------------------------------------------------------------------
| Database
|--------------------------------------------------------------------------
*/

Connection::configure($config['database'] ?? []);

Model::setConnection(Connection::get());
Model::setGrammar(Connection::grammar());

/*
|--------------------------------------------------------------------------
| Routes (must use SAME router instance)
|--------------------------------------------------------------------------
*/

require __DIR__ . '/../routes/api.php';

/*
|--------------------------------------------------------------------------
| Return app
|--------------------------------------------------------------------------
*/

return $app;
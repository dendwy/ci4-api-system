<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

$routes->group('api/v1', ['namespace' => 'App\Controllers\Api\V1'], static function ($routes) {
    $routes->resource('users', ['controller' => 'UsersController']);
    $routes->resource('products', ['controller' => 'ProductsController']);
    $routes->resource('orders', ['controller' => 'OrdersController']);
});

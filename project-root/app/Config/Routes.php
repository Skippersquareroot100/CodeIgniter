<?php

use App\Controllers\GetController;
use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->get('/login/(:num)', [ GetController::class, 'paramInt']);

//$routes->get('/login/(:any)', 'GetController::index/$1');


$routes->get('/login/(:alpha)/(:num)', 'GetController::doubleParam/$1/$2');
$routes->get('/product', [ GetController::class, 'query']);
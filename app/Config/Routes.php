<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// $routes->get('/', 'Home::index');

$routes->get('/', 'UserController::login');
$routes->match(['get', 'post'], '/login', 'UserController::login');
$routes->match(['get', 'post'], 'register', 'UserController::register');
$routes->get('/dashboard', 'UserController::dashboard');
$routes->match(['get', 'post'], '/create', 'UserController::create');
$routes->match(['get', 'post'], '/edit/(:num)', 'UserController::edit/$1');
$routes->get('/delete/(:num)', 'UserController::delete/$1');
$routes->get('/logout', 'UserController::logout');
$routes->match(['get', 'post'], 'change-password', 'UserController::changePassword');




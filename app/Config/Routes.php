<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('recipes', 'Recipes::index');

// OnlyCakes
$routes->get('recipes/view/(:num)', 'Recipes::view/$1');


$routes->get('recipes', 'Recipes::index');
$routes->get('recipes/search', 'Recipes::search');
$routes->get('recipes/create', 'Recipes::create', ['filter' => 'auth']);
$routes->post('recipes/store', 'Recipes::store', ['filter' => 'auth']);
$routes->get('recipes/view/(:num)', 'Recipes::view/$1');
$routes->get('recipes/edit/(:num)', 'Recipes::edit/$1', ['filter' => 'auth']);
$routes->post('recipes/update/(:num)', 'Recipes::update/$1', ['filter' => 'auth']);
$routes->get('recipes/delete/(:num)', 'Recipes::delete/$1', ['filter' => 'auth']);

service('auth')->routes($routes);

// Auth routes
$routes->group('auth', function ($routes) {
    $routes->get('login', 'Auth::login');
    $routes->post('attemptLogin', 'Auth::attemptLogin');
    $routes->get('register', 'Auth::register');
    $routes->post('attemptRegister', 'Auth::attemptRegister');
    $routes->get('logout', 'Auth::logout');
});

// Admin routes
$routes->group('admin', ['filter' => 'auth:admin'], function ($routes) {
    $routes->get('/', 'Admin::dashboard');
    $routes->get('users', 'Admin::users');
    $routes->get('recipes', 'Admin::recipes');
});


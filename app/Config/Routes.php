<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('recipes', 'RecipesController::index');

// OnlyCakes
$routes->get('recipes/view/(:num)', 'RecipesController::view/$1');


$routes->get('recipes', 'RecipesController::index');
$routes->get('recipes/search', 'RecipesController::search');
$routes->get('recipes/create', 'RecipesController::create', ['filter' => 'auth']);
$routes->post('recipes/store', 'RecipesController::store', ['filter' => 'auth']);
$routes->get('recipes/view/(:num)', 'RecipesController::view/$1');
$routes->get('recipes/edit/(:num)', 'RecipesController::edit/$1', ['filter' => 'auth']);
$routes->post('recipes/update/(:num)', 'RecipesController::update/$1', ['filter' => 'auth']);
$routes->post('recipes/update/(:num)', 'RecipesController::update/$1');
$routes->get('recipes/delete/(:num)', 'RecipesController::delete/$1', ['filter' => 'auth']);
$routes->match(['post', 'put'], 'recipes/update/(:num)', 'RecipesController::update/$1', ['filter' => 'auth']);


$routes->post('recipes/comment/(:num)', 'RecipesController::addComment/$1');
$routes->match(['get', 'post'], 'comments/edit/(:num)', 'RecipesController::editComment/$1');
$routes->get('comments/delete/(:num)', 'RecipesController::deleteComment/$1');

service('auth')->routes($routes);

// Auth routes
//$routes->group('auth', function ($routes) {
//    $routes->get('login', 'Auth::login');
//    $routes->post('attemptLogin', 'Auth::attemptLogin');
//    $routes->get('register', 'Auth::register');
//    $routes->post('attemptRegister', 'Auth::attemptRegister');
//    $routes->get('logout', 'Auth::logout');
//    $routes->post('logout', 'Auth::logout');
//});
//
//// Admin routes
//$routes->group('admin', ['filter' => 'auth:admin'], function ($routes) {
//    $routes->get('/', 'Admin::dashboard');
//    $routes->get('users', 'Admin::users');
//    $routes->get('recipes', 'Admin::recipes');
//});




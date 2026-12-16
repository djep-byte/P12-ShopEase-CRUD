<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->setAutoRoute(false);

// Public pages
$routes->get('/', 'Shop::index');
$routes->get('products', 'Shop::products');
$routes->get('category/(:segment)', 'Shop::category/$1');
$routes->get('about', 'Shop::about');

// Authentication
$routes->get('login', 'AuthController::login', ['filter' => 'guest']);
$routes->post('login', 'AuthController::attemptLogin', ['filter' => 'guest']);

$routes->get('register', 'AuthController::register', ['filter' => 'guest']);
$routes->post('register', 'AuthController::attemptRegister', ['filter' => 'guest']);

$routes->post('logout', 'AuthController::logout', ['filter' => 'auth']);

// Account
$routes->get('akun', 'AccountController::index', ['filter' => 'auth']);

$routes->get('admin/dashboard', 'AccountController::admin', [
    'filter' => 'auth:admin',
]);

$routes->get('operator/dashboard', 'AccountController::operator', [
    'filter' => 'auth:operator',
]);

// Contact
$routes->get('contact', 'AccountController::contact');
$routes->post('contact/send', 'AccountController::send');

// Product Management
$routes->group('manage', ['filter' => 'auth:admin,operator'], static function ($routes) {

    $routes->get('/', 'ProductController::dashboard');

    // Categories
    $routes->get('categories', 'CategoryController::index');
    $routes->post('categories/store', 'CategoryController::store');
    $routes->post('categories/update/(:num)', 'CategoryController::update/$1');
    $routes->post('categories/delete/(:num)', 'CategoryController::delete/$1');

    // Products
    $routes->get('products', 'ProductController::index');
    $routes->get('products/create', 'ProductController::create');
    $routes->post('products/store', 'ProductController::store');

    $routes->get('products/edit/(:num)', 'ProductController::edit/$1');
    $routes->post('products/update/(:num)', 'ProductController::update/$1');
    $routes->post('products/delete/(:num)', 'ProductController::delete/$1');

    // Inventory
    $routes->post('products/stock/(:num)', 'ProductController::updateStock/$1');
    // Product Gallery
$routes->get(
    'products/gallery/(:num)',
    'ProductImageController::index/$1'
);

$routes->post(
    'products/gallery/(:num)/upload',
    'ProductImageController::upload/$1'
);

$routes->post(
    'products/gallery/(:num)/primary/(:num)',
    'ProductImageController::primary/$1/$2'
);

$routes->post(
    'products/gallery/(:num)/delete/(:num)',
    'ProductImageController::delete/$1/$2'
);
});
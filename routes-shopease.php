<?php
$routes->get('/', 'Shop::index');
$routes->get('products', 'Shop::products');
$routes->get('category/(:segment)', 'Shop::category/$1');
$routes->get('about', 'Shop::about');
$routes->setAutoRoute(false);
$routes->get('login','AuthController::login',['filter'=>'guest']);
$routes->post('login','AuthController::attemptLogin',['filter'=>'guest']);
$routes->get('register','AuthController::register',['filter'=>'guest']);
$routes->post('register','AuthController::attemptRegister',['filter'=>'guest']);
$routes->post('logout','AuthController::logout',['filter'=>'auth']);
$routes->get('akun','AccountController::index',['filter'=>'auth']);
$routes->get('admin/dashboard','AccountController::admin',['filter'=>'auth:admin']);
$routes->get('operator/dashboard','AccountController::operator',['filter'=>'auth:operator']);
$routes->get('contact','AccountController::contact');
$routes->post('contact/send','AccountController::send');


<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Homepage
$routes->get('/', 'NewsController::index');

// Article Details
$routes->get('article/(:num)', 'NewsController::show/$1');

// User Registration
$routes->get('signup', 'AuthController::signup');
$routes->post('register', 'AuthController::register');

// User Login
$routes->get('login', 'AuthController::login');
$routes->post('authenticate', 'AuthController::authenticate');

// User Logout
$routes->post('logout', 'AuthController::logout');

// Protected User Dashboard
$routes->get(
    'dashboard',
    'DashboardController::index',
    ['filter' => 'auth']
);

// Protected Admin Dashboard
$routes->get(
    'admin',
    'AdminController::index',
    ['filter' => 'admin']
);

// Admin News Management
$routes->get(
    'admin/news',
    'AdminController::news',
    ['filter' => 'admin']
);

// Display Add News Form
$routes->get(
    'admin/news/create',
    'AdminController::create',
    ['filter' => 'admin']
);

// Save News Article
$routes->post(
    'admin/news/store',
    'AdminController::store',
    ['filter' => 'admin']
);

// Edit News Article
$routes->get(
    'admin/news/edit/(:num)',
    'AdminController::edit/$1',
    ['filter' => 'admin']
);

// Delete News Article
$routes->post(
    'admin/news/delete/(:num)',
    'AdminController::delete/$1',
    ['filter' => 'admin']
);

// Update News Article
$routes->post(
    'admin/news/update/(:num)',
    'AdminController::update/$1',
    ['filter' => 'admin']
);
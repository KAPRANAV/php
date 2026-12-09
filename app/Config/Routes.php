<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'AuthController::login');

// Authentication
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::attemptLogin');
$routes->get('register', 'AuthController::register');
$routes->post('register', 'AuthController::attemptRegister');
$routes->get('logout', 'AuthController::logout');

// Protected Workspace Routes
$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('dashboard', 'DashboardController::index');

    // Employees
    $routes->get('employees', 'EmployeeController::index');
    $routes->get('employees/search', 'EmployeeController::search');
    $routes->get('employees/create', 'EmployeeController::create');
    $routes->post('employees/store', 'EmployeeController::store');
    $routes->get('employees/(:num)', 'EmployeeController::show/$1');
    $routes->get('employees/(:num)/edit', 'EmployeeController::edit/$1');
    $routes->post('employees/(:num)/update', 'EmployeeController::update/$1');
    $routes->post('employees/(:num)/delete', 'EmployeeController::delete/$1');

    // Departments
    $routes->get('departments', 'DepartmentController::index');
    $routes->get('departments/search', 'DepartmentController::search');
    $routes->get('departments/create', 'DepartmentController::create');
    $routes->post('departments/store', 'DepartmentController::store');
    $routes->get('departments/(:num)/edit', 'DepartmentController::edit/$1');
    $routes->post('departments/(:num)/update', 'DepartmentController::update/$1');
    $routes->post('departments/(:num)/delete', 'DepartmentController::delete/$1');
});

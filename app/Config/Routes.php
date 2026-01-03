<?php
use CodeIgniter\Router\RouteCollection;


// dd(config('Filters')->aliases);

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index', ['filter' => 'auth']);
$routes->get('/login', 'Login::index');
$routes->post('/login/auth', 'Login::auth');
$routes->get('/login/hash', 'Login::test');
$routes->get('/logout', 'Login::logout');
$routes->get('/login/arrtojson', 'Login::arr_to_json');
$routes->get('/admin/login-logs', 'LoginLogs::index', ['filter' => 'auth']);

$routes->get('/sso/login', 'Login::sso_login');

$routes->group('employee', ['filter' => 'auth'],function ($routes) {
    $routes->get('/', 'Employee::index');
    $routes->get('create', 'Employee::create');
    $routes->post('store', 'Employee::store');
    $routes->get('edit/(:num)', 'Employee::edit/$1');
    $routes->post('update/(:num)', 'Employee::update/$1');
    $routes->get('delete/(:num)', 'Employee::delete/$1');
    
    $routes->post('search', 'Employee::search');
});

$routes->group('companies', ['filters' => 'auth, authToken'],function ($routes) {
    $routes->get('/', 'Company::index');
    $routes->get('create', 'Company::create');
    $routes->post('store', 'Company::store');
    $routes->get('edit/(:num)', 'Company::edit/$1');
    $routes->post('update/(:num)', 'Company::update/$1');
    $routes->get('delete/(:num)', 'Company::delete/$1');
    
    $routes->post('search', 'Company::search');
    $routes->get('get-companies', 'Company::GetCompanies');
});

$routes->group('users', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'Users::index');
    $routes->get('create', 'Users::create');
    $routes->post('store', 'Users::store');
    $routes->get('edit/(:num)', 'Users::edit/$1');
    $routes->post('update/(:num)', 'Users::update/$1');
    $routes->get('delete/(:num)', 'Users::delete/$1');
    $routes->post('search', 'users::search');

    $routes->get('get-users', 'Users::getUsers');
    $routes->get('get-workers', 'Users::getWorkers');
    
});


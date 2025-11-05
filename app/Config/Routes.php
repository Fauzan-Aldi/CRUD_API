<?php

namespace Config;

use App\Controllers\UserController;

// Create a new instance of our RouteCollection class.
$routes = Services::routes();

// Load the system's routing file first, so that the app and ENVIRONMENT
// can override as needed.
if (file_exists(SYSTEMPATH . 'Config/Routes.php')) {
    require SYSTEMPATH . 'Config/Routes.php';
}

/*
 * --------------------------------------------------------------------
 * Router Setup
 * --------------------------------------------------------------------
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(true);

/*
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */ 
$routes->get('/api/users', 'UserController::index');


   
// We get a performance increase by specifying the default
// route since we don't have to scan directories.
$routes->get('/', function() {

    return redirect()->to('users');
});

$routes->resource('users');

/* Rute API khusus (tidak mengganti web)
$routes->get('users/apiIndex', 'Users::apiIndex');
$routes->get('users/apiShow/(:num)', 'Users::apiShow/$1');
$routes->post('users/apiCreate', 'Users::apiCreate');
$routes->post('users/apiUpdate/(:num)', 'Users::apiUpdate/$1'); // POST bisa juga PUT
$routes->delete('users/apiDelete/(:num)', 'Users::apiDelete/$1');
*/
$routes->get('/api/users', 'UserController::index');
$routes->get('/api/users/(:num)', 'UserController::show/$1');
$routes->post('/api/users', 'UserController::create');
$routes->put('/api/users/(:num)', 'UserController::update/$1');
$routes->delete('/api/users/(:num)', 'UserController::delete/$1');


/*
 * --------------------------------------------------------------------
 * Additional Routing
 * --------------------------------------------------------------------
 *
 * There will often be times that you need additional routing and you
 * need it to be able to override any defaults in this file. Environment
 * based routes is one such time. require() additional route files here
 * to make that happen.
 *
 * You will have access to the $routes object within that file without
 * needing to reload it.
 */
if (file_exists(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
    require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}

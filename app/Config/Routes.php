<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Routes publiques
$routes->get('/', 'Home::index');
$routes->get('/accueil', 'Home::complete');

// Routes d'authentification
$routes->get('/login', 'Home::login');
$routes->post('/auth/authenticate', 'AuthController::authenticate');
$routes->get('/inscription', 'AuthController::register');
$routes->post('/auth/register', 'AuthController::register');
$routes->get('/auth/logout', 'AuthController::logout');

// Routes clients (protégées par filtres)
$routes->get('/dashboard', 'UserController::dashboard', ['filter' => 'auth']);
$routes->get('/creneaux', 'CreneauController::list');
$routes->get('/reservations', 'ReservationController::myReservations', ['filter' => 'auth']);
$routes->post('/reservation/cancel/(:num)', 'ReservationController::cancel/$1', ['filter' => 'auth']);
$routes->get('/profile', 'UserController::profile', ['filter' => 'auth']);
$routes->post('/profile/update', 'UserController::update', ['filter' => 'auth']);
$routes->post('/profile/change-password', 'UserController::changePassword', ['filter' => 'auth']);

// Routes admin (protégées par filtres)
$routes->get('/admin', 'AdminController::dashboard', ['filter' => 'admin']);
$routes->get('/admin/reservations', 'AdminController::reservations', ['filter' => 'admin']);
$routes->post('/admin/reservation/confirm/(:num)', 'AdminController::confirmReservation/$1', ['filter' => 'admin']);
$routes->post('/admin/reservation/refuse/(:num)', 'AdminController::refuseReservation/$1', ['filter' => 'admin']);
$routes->get('/admin/creneaux', 'AdminController::creneaux', ['filter' => 'admin']);
$routes->get('/admin/creneaux/new', 'AdminController::newCreneau', ['filter' => 'admin']);
$routes->post('/admin/creneaux/store', 'AdminController::storeCreneau', ['filter' => 'admin']);
$routes->get('/admin/creneaux/edit/(:num)', 'AdminController::editCreneau/$1', ['filter' => 'admin']);
$routes->post('/admin/creneaux/delete/(:num)', 'AdminController::deleteCreneau/$1', ['filter' => 'admin']);
$routes->get('/admin/clients', 'AdminController::clients', ['filter' => 'admin']);


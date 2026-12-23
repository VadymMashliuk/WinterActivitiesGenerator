<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('/auth', 'Auth::index');
$routes->get('/registrationForm', 'Home::registrationForm');
$routes->post('/register', 'Auth::register');
$routes->get('/loginForm', 'Home::loginForm');
$routes->post('/login', 'Auth::login');
$routes->post('/logout', 'Auth::logout');
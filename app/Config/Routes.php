<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Halaman utama (5 halaman aplikasi, semuanya lewat Routing)
$routes->get('/', 'Home::index');
$routes->get('profile', 'Profile::index');
$routes->get('portofolio', 'Portofolio::index');
$routes->get('artikel', 'Artikel::index');
$routes->get('artikel/(:segment)', 'Artikel::detail/$1');
$routes->get('about', 'About::index');

// Login / Logout (session)
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::proses');
$routes->get('logout', 'Auth::logout');

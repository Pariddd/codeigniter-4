<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/welcome', 'Welcome::index');
$routes->get('/mahasiswa', 'Mahasiswa::index');
$routes->get('/mahasiswa/visi', 'Mahasiswa::visi');
$routes->get('/dosen', 'Dosen::index');
$routes->get('/dosen/profil', 'Dosen::profil');
// $routes->get('/', function () {
//   return view('home');
// });

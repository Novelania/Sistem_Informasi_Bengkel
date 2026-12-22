<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('dashboard', 'Dashboard::index');
$routes->get('pelanggan', 'Pelanggan::index');
$routes->get('kendaraan', 'Kendaraan::index');
$routes->get('mekanik', 'Mekanik::index');
$routes->get('jasa-servis', 'JasaServis::index');
$routes->get('sparepart', 'Sparepart::index');

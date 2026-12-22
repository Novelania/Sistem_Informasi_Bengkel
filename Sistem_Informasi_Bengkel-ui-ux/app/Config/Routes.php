<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('dashboard', 'Dashboard::index');
$routes->get('pelanggan', 'Pelanggan::index');
$routes->post('pelanggan/store', 'Pelanggan::store');
$routes->post('pelanggan/update/(:num)', 'Pelanggan::update/$1');
$routes->post('pelanggan/delete/(:num)', 'Pelanggan::delete/$1');
$routes->get('kendaraan', 'Kendaraan::index');
$routes->post('kendaraan/store', 'Kendaraan::store');
$routes->post('kendaraan/update/(:num)', 'Kendaraan::update/$1');
$routes->post('kendaraan/delete/(:num)', 'Kendaraan::delete/$1');
$routes->get('mekanik', 'Mekanik::index');
$routes->post('mekanik/store', 'Mekanik::store');
$routes->post('mekanik/update/(:num)', 'Mekanik::update/$1');
$routes->post('mekanik/delete/(:num)', 'Mekanik::delete/$1'); 
$routes->get('jasa-servis', 'JasaServis::index');
$routes->post('jasa-servis/store', 'JasaServis::store');
$routes->post('jasa-servis/update/(:num)', 'JasaServis::update/$1');
$routes->post('jasa-servis/delete/(:num)', 'JasaServis::delete/$1');
$routes->get('sparepart', 'Sparepart::index');
$routes->post('sparepart/store', 'Sparepart::store');
$routes->post('sparepart/update/(:num)', 'Sparepart::update/$1');
$routes->post('sparepart/delete/(:num)', 'Sparepart::delete/$1');
$routes->get('transaksi-servis', 'TransaksiServis::index');
$routes->post('transaksi-servis/store', 'TransaksiServis::store');
$routes->post('transaksi-servis/update/(:num)', 'TransaksiServis::update/$1');
$routes->post('transaksi-servis/delete/(:num)', 'TransaksiServis::delete/$1');
// Pembayaran
$routes->get('pembayaran', 'Pembayaran::index');
$routes->post('pembayaran/bayar/(:num)', 'Pembayaran::bayar/$1');
// Laporan
$routes->get('laporan', 'Laporan::index');
// Auth
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attemptLogin');
$routes->get('logout', 'Auth::logout');

// Profil
$routes->get('profil', 'Profil::index');
$routes->post('profil/update', 'Profil::update');
<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ===============================
// Routes Default
// ===============================
$routes->get('/', 'Home::index');

// ===============================
// Routes Halaman Lain
// ===============================
$routes->get('/dunia', 'Halodunia::halodunia');
$routes->get('/latihanview', 'HelloWorld::index');
$routes->get('/skills', 'PagesController::skills');

// ===============================
// Routes FormController
// ===============================
$routes->get('/form', 'FormController::index');
$routes->post('/form/submit', 'FormController::submit');
$routes->get('/form/views_dataMahasiswa', 'FormController::data');

// ===============================
// Routes CRUD Mahasiswa
// ===============================

$routes->get('/crud', 'Crud::index');                                         // Tampilkan semua data
$routes->match(['get', 'post'], '/crud/upload', 'Crud::upload');             // Form tambah + simpan data

$routes->get('/crud/edit/(:segment)', 'Crud::edit/$1');                      // Form edit data umum
$routes->post('/crud/update/(:segment)', 'Crud::update/$1');                // Proses update data umum

$routes->get('/crud/edit-nim/(:segment)', 'Crud::editNim/$1');              // Form khusus ubah NIM
$routes->post('/crud/update-nim', 'Crud::updateNim');                       // Proses ubah NIM

$routes->get('/crud/hapus/(:segment)', 'Crud::hapus/$1');                   // Hapus data

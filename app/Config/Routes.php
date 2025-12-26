<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::login');
$routes->get('/loginreal', 'Home::loginreal');
$routes->post('home/proseslogin', 'Home::proseslogin');
$routes->get('pages/dashboard', 'Pages::dashboard', ['filter' => 'auth']);
$routes->get('pages/checklistaudit', 'Pages::checklist', ['filter' => 'auth']);
$routes->get('pages/jadwalaudit', 'Pages::jadwal', ['filter' => 'auth']);
$routes->get('pages/temuanaudit', 'Pages::temuan', ['filter' => 'auth']);
$routes->get('pages/notifikasi', 'Pages::notifikasi', ['filter' => 'auth']);
$routes->delete('checklist/deletestandar/(:num)', 'Checklist::deletestandar/$1', ['filter' => 'auth']);
$routes->delete('checklist/deleteitem/(:num)', 'Checklist::deleteItem/$1', ['filter' => 'auth']);
$routes->delete('temuan/deletetemuan/(:num)', 'Temuan::deletetemuan/$1', ['filter' => 'auth']);
$routes->post('checklist/createstandar', 'Checklist::createstandar', ['filter' => 'auth']);
$routes->post('checklist/createitem', 'Checklist::createitem', ['filter' => 'auth']);
$routes->post('/checklist/editItem/(:num)', 'Checklist::editItem/$1', ['filter' => 'auth']);
$routes->post('/temuan/createtemuan', 'Temuan::createtemuan', ['filter' => 'auth']);
$routes->post('/temuan/edittemuan', 'Temuan::edittemuan', ['filter' => 'auth']);
$routes->get('/logout', 'Home::logout', ['filter' => 'auth']);
$routes->post('/kalender/tambahJadwal', 'Kalender::tambahJadwal', ['filter' => 'auth']);
$routes->post('/kalender/editJadwal/(:num)', 'Kalender::editjadwal/$1', ['filter' => 'auth']);
$routes->get('jadwal/(:any)', 'Kalender::getJadwal/$1', ['filter' => 'auth']);
$routes->post('/hapusJadwal/(:num)', 'Kalender::hapusJadwal/$1', ['filter' => 'auth']);
$routes->get('notifikasi/getNotifikasi', 'Notifikasi::getNotifikasi', ['filter' => 'auth']);
$routes->get('/getTanggalJadwal', 'Kalender::getTanggalJadwal');

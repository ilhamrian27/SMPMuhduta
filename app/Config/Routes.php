<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/news', 'Home::news');
$routes->get('/activities', 'Home::activities'); 
$routes->get('/ppdb', 'Home::ppdb');
$routes->get('/guru', 'Home::guru'); 
$routes->get('/about', 'Home::about'); 
$routes->get('/visi', 'Home::visi');
$routes->get('/contact', 'Home::contact');
$routes->get('/home', 'Home::home');
$routes->get('Home/search', 'Home::search');
$routes->get('/prestasiSiswa', 'Home::prestasiSiswa');
$routes->get('/prestasiGuru', 'Home::prestasiGuru');
$routes->get('/ekstrakulikuler', 'Home::ekstrakulikuler');

// Login
$routes->get('/admin', 'UserController::login');
$routes->post('/authenticate', 'UserController::authenticate');
$routes->get('/logout', 'UserController::logout');


// User Management
$routes->get('/users', 'UserController::index');
$routes->get('/users/create', 'UserController::create');
$routes->post('/users/store', 'UserController::store');
$routes->get('/users/edit/(:num)', 'UserController::edit/$1');
$routes->post('/users/update/(:num)', 'UserController::update/$1');
$routes->get('/users/delete/(:num)', 'UserController::delete/$1');

// Admin Routes
$routes->group('admin', function ($routes) {
    $routes->get('home', 'Admin::home');
    $routes->get('login', 'UserController::login');

    $routes->get('berita', 'Admin::berita');
    $routes->get('/berita', 'BeritaController::index');


    $routes->get('/berita/delete/(:num)', 'BeritaController::delete/$1');

    $routes->get('kegiatan', 'Admin::kegiatan');
    $routes->get('ppdbAdmin', 'Admin::ppdbAdmin');
    $routes->get('pegawai', 'Admin::pegawai');
    $routes->get('visiMisi', 'Admin::visiMisi');
    $routes->get('prestasiSiswa', 'Admin::prestasiSiswa');
    $routes->get('prestasiGuru', 'Admin::prestasiGuru');

    $routes->get('visi-misi', 'Admin::visiMisi');
    $routes->get('/visi-misi', 'VisiMisiController::index');
    
    $routes->post('/admin/visi-misi/delete/(:segment)', 'VisiMisiController::delete/$1');
    $routes->post('/admin/visi-misi/delete/(:segment)', 'VisiMisiController::delete/$1');

    $routes->get('/admin/pegawai', 'PegawaiController::index');

    $routes->get('/admin/prestasiSiswa', 'siswaController::index');

    $routes->get('/admin/prestasiGuru', 'guruController::index');

    $routes->get('/kegiatan', 'KegiatanController::index'); 

    $routes->get('ppdb', 'PpdbController::index');

    $routes->get('/kegiatan/delete/(:segment)', 'KegiatanController::delete/$1'); 

});

//route crud berita
$routes->post('berita/create', 'BeritaController::create');
$routes->post('/berita/update/(:num)', 'BeritaController::update/$1');
$routes->post('/berita/delete/(:num)', 'BeritaController::delete/$1');
$routes->get('berita/detail/(:num)', 'BeritaController::detail/$1');


//route crud  kegiatan
$routes->post('admin/kegiatan/save', 'KegiatanController::save');
$routes->get('admin/kegiatan/edit/(:segment)', 'KegiatanController::edit/$1'); 
$routes->post('admin/kegiatan/update/(:segment)', 'KegiatanController::update/$1');
$routes->get('kegiatan/delete/(:segment)', 'KegiatanController::delete/$1');
$routes->get('activities/detail/(:segment)', 'KegiatanController::detail/$1');

//route pegawai
$routes->post('/admin/pegawai/create', 'PegawaiController::create');
$routes->get('/admin/pegawai/edit/(:segment)', 'PegawaiController::edit/$1');
$routes->post('/admin/pegawai/update/(:segment)', 'PegawaiController::update/$1');
$routes->get('/admin/pegawai/delete/(:segment)', 'PegawaiController::delete/$1');

//route untuk ppdb
$routes->post('admin/ppdb/tambah', 'PpdbController::create');
$routes->post('admin/ppdb/edit/(:segment)', 'PpdbController::edit/$1');
$routes->delete('ppdb/hapus/(:segment)', 'PpdbController::delete/$1');

//routw visi misi
$routes->post('admin/visi-misi/save', 'VisiMisiController::save');
$routes->post('/admin/visi-misi/update/(:segment)', 'VisiMisiController::update/$1');

//restasi siswa
$routes->post('prestasiSiswa/create', 'siswaController::create');
$routes->post('prestasiSiswa/update/(:segment)', 'siswaController::update/$1');
$routes->post('prestasiSiswa/delete/(:segment)', 'siswaController::delete/$1');
$routes->get('prestasiSiswa/detail/(:segment)', 'siswaController::detail/$1');

//prestasi guru
$routes->post('prestasiGuru/create', 'guruController::create');
$routes->post('prestasiGuru/update/(:segment)', 'guruController::update/$1');
$routes->post('prestasiGuru/delete/(:segment)', 'guruController::delete/$1');
$routes->get('prestasiGuru/detail/(:segment)', 'guruController::detail/$1');

$route['default_controller'] = 'home';
$route['students'] = 'students/list';

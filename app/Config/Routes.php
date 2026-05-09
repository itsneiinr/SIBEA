<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection
 */
$routes->get('/', 'Home::index');
$routes->get('/home', 'Home::index');


//MAHASISWA - AUTH, PROFIL, DASHBOARD//
$routes->get('/login-mahasiswa', 'AuthMahasiswa::login');
$routes->get('/login_mahasiswa', 'AuthMahasiswa::login');
$routes->post('/proses_login', 'AuthMahasiswa::prosesLogin');
$routes->post('/register_mahasiswa', 'AuthMahasiswa::register');

$routes->get('/dashboard_mahasiswa', 'AuthMahasiswa::dashboardMahasiswa');
$routes->get('/profile_mahasiswa', 'AuthMahasiswa::profile');
$routes->get('/logout_mahasiswa', 'AuthMahasiswa::logout');


//MAHASISWA - BEASISWA (Informasi, Pendaftaran)//
$routes->get('/daftar_beasiswa', 'AuthMahasiswa::daftarBeasiswa');
$routes->get('/detail_beasiswa/(:num)', 'AuthMahasiswa::detailBeasiswa/$1');

$routes->post('/mahasiswa/simpan', 'AuthMahasiswa::simpan');
$routes->post('/mahasiswa/data_pendaftar', 'AuthMahasiswa::simpan');
$routes->get('/data_pendaftar', 'AuthMahasiswa::dataPendaftar');

$routes->get('/unduh_bukti', 'AuthMahasiswa::unduhBukti');
$routes->get('/mahasiswa/download-surat/(:num)', 'AuthMahasiswa::downloadSurat/$1');


//MAHASISWA - LAPORAN BEASISWA//
$routes->get('/laporan', 'AuthMahasiswa::laporan');
$routes->post('/laporan/simpan', 'AuthMahasiswa::simpanLaporan');


//ADMIN - AUTH & DASHBOARD//
$routes->get('/login-admin', 'AuthAdmin::index');
$routes->get('/login_admin', 'AuthAdmin::index');
$routes->post('/authadmin/login', 'AuthAdmin::login');
$routes->get('/logout_admin', 'AuthAdmin::logout');
$routes->get('/admin/dashboard_admin', 'AuthAdmin::dashboardAdmin');


//ADMIN - DATA PENDAFTAR & SELEKSI//
$routes->get('/admin/pendaftar', 'AuthAdmin::pendaftar');
$routes->get('/admin/data_pendaftar', 'AuthAdmin::pendaftar');

$routes->get('/admin/status_seleksi', 'AuthAdmin::statusSeleksi');
$routes->get('/admin/seleksi', 'AuthAdmin::statusSeleksi');

$routes->get('/admin/verifikasi', 'AuthAdmin::verifikasi');


//ADMIN - GENERATE SURAT/
$routes->get('/admin/generate-surat', 'AuthAdmin::generateSurat');
$routes->get('/admin/generate_surat', 'AuthAdmin::generateSurat');

// PROSES generate surat//
$routes->get('/admin/generate-surat/buat/(:num)', 'AuthAdmin::buatSurat/$1');
$routes->get('/admin/generate_surat/buat/(:num)', 'AuthAdmin::buatSurat/$1');

//ADMIN - CRUD BEASISWA//
$routes->get('/admin/beasiswa', 'Beasiswa::index');
$routes->get('/admin/beasiswa/tambah', 'Beasiswa::tambah');
$routes->post('/admin/beasiswa/simpan', 'Beasiswa::simpan');
$routes->get('/admin/beasiswa/edit/(:num)', 'Beasiswa::edit/$1');
$routes->post('/admin/beasiswa/update/(:num)', 'Beasiswa::update/$1');
$routes->get('/admin/beasiswa/hapus/(:num)', 'Beasiswa::hapus/$1');


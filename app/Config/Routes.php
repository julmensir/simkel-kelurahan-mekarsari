<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'AuthController::login');
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::attemptLogin');
$routes->post('logout', 'AuthController::logout');

$routes->group('', ['filter' => ['auth', 'active']], static function ($routes) {
    $routes->get('dashboard', 'DashboardController::index');

    // Profil Saya & Ganti Password Mandiri
    $routes->get('profil', 'ProfilController::index');
    $routes->post('profil/update', 'ProfilController::updateProfil');
    $routes->post('profil/password', 'ProfilController::updatePassword');

    // Data Keluarga & Warga
    $routes->get('warga', 'WargaController::index');
    $routes->post('warga/keluarga', 'WargaController::storeKeluarga');
    $routes->post('warga/keluarga/(:num)/update', 'WargaController::updateKeluarga/$1');
    $routes->post('warga', 'WargaController::store');
    $routes->post('warga/(:num)/update', 'WargaController::update/$1');
    $routes->post('warga/(:num)/status', 'WargaController::updateStatus/$1');

    // Laporan Terpusat (Cetak & CSV)
    $routes->get('laporan', 'LaporanController::index');
    $routes->get('laporan/(:alpha)/csv', 'LaporanController::csv/$1');
    $routes->get('laporan/(:alpha)', 'LaporanController::show/$1');

    // Khusus Admin Kelurahan
    $routes->group('', ['filter' => 'role:admin_kelurahan'], static function ($routes) {
        $routes->get('wilayah', 'WilayahController::index');
        $routes->post('wilayah/kampung', 'WilayahController::storeKampung');
        $routes->post('wilayah/kampung/(:num)/update', 'WilayahController::updateKampung/$1');
        $routes->post('wilayah/rw', 'WilayahController::storeRw');
        $routes->post('wilayah/rw/(:num)/update', 'WilayahController::updateRw/$1');
        $routes->post('wilayah/rt', 'WilayahController::storeRt');
        $routes->post('wilayah/rt/(:num)/update', 'WilayahController::updateRt/$1');
        $routes->post('wilayah/(:alpha)/(:num)/delete', 'WilayahController::delete/$1/$2');

        $routes->get('users', 'UserController::index');
        $routes->post('users', 'UserController::store');
        $routes->post('users/(:num)/update', 'UserController::update/$1');
        $routes->post('users/(:num)/toggle', 'UserController::toggle/$1');

        $routes->get('aset', 'AsetController::index');
        $routes->post('aset', 'AsetController::store');
        $routes->post('aset/(:num)/update', 'AsetController::update/$1');
        $routes->post('aset/(:num)/kondisi', 'AsetController::updateKondisi/$1');

        $routes->post('warga/(:num)/reveal-nik', 'WargaController::revealNik/$1');
        $routes->get('audit', 'AuditController::index');
    });

    // Admin Kelurahan & Admin Kampung
    $routes->group('', ['filter' => 'role:admin_kelurahan,admin_kampung'], static function ($routes) {
        $routes->get('program-kerja', 'ProgramKerjaController::index');
        $routes->post('program-kerja', 'ProgramKerjaController::store');
        $routes->post('program-kerja/(:num)/update', 'ProgramKerjaController::update/$1');
        $routes->post('program-kerja/(:num)/status', 'ProgramKerjaController::updateStatus/$1');

        $routes->get('struktur', 'StrukturController::index');
        $routes->post('struktur/periode', 'StrukturController::storePeriode');
        $routes->post('struktur', 'StrukturController::store');
        $routes->post('struktur/(:num)/update', 'StrukturController::update/$1');

        $routes->get('sarana', 'SaranaController::index');
        $routes->post('sarana', 'SaranaController::store');
        $routes->post('sarana/(:num)/update', 'SaranaController::update/$1');
        $routes->post('sarana/(:num)/kondisi', 'SaranaController::updateKondisi/$1');
    });

    // Musrenbang (Kelurahan, Kampung, RW)
    $routes->group('musrenbang', ['filter' => 'role:admin_kelurahan,admin_kampung,admin_rw'], static function ($routes) {
        $routes->get('/', 'MusrenbangController::index');
        $routes->post('/', 'MusrenbangController::store');
        $routes->post('(:num)/verifikasi', 'MusrenbangController::verifikasi/$1');
        $routes->post('(:num)/keputusan', 'MusrenbangController::keputusan/$1');
    });
});

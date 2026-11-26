<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\StatusController;

use App\Http\Controllers\Admin\AkiController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PendaftarController;
use App\Http\Controllers\Admin\PendidikanController;
use App\Http\Controllers\Admin\JurusanController;
use App\Http\Controllers\Admin\KeahlianController;
use App\Http\Controllers\Admin\AgamaController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\LaporanAkiController;
use App\Http\Controllers\Admin\RekapStatistikController;
use App\Http\Controllers\Admin\ProfilAdminController;
use App\Http\Controllers\Admin\LogAktivitasController;
use App\Http\Controllers\Admin\UserController;

use App\Http\Controllers\Petugas\DashboardController as PetugasDashboardController;
use App\Http\Controllers\Petugas\ProfilPetugasController;


/*
|--------------------------------------------------------------------------
| HALAMAN UTAMA
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
})->name('home');


/*
|--------------------------------------------------------------------------
| LOGIN
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');


/*
|--------------------------------------------------------------------------
| DASHBOARD PETUGAS
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:petugas'])
    ->prefix('petugas')
    ->name('petugas.')
    ->group(function () {

        Route::get('/dashboard', [PetugasDashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/profil', [ProfilPetugasController::class, 'index'])
            ->name('profil.index');

        Route::put('/profil', [ProfilPetugasController::class, 'update'])
            ->name('profil.update');

    });


/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


/*
|--------------------------------------------------------------------------
| PENDAFTARAN AK/I
|--------------------------------------------------------------------------
*/

Route::prefix('pendaftaran')->group(function () {

    Route::get('/', [PendaftaranController::class, 'index'])
        ->name('pendaftaran');

    Route::get('/step-1', [PendaftaranController::class, 'step1'])
        ->name('pendaftaran.step1');

    Route::post('/step-1', [PendaftaranController::class, 'step1Store'])
        ->name('pendaftaran.step1.store');

    Route::get('/step-2', [PendaftaranController::class, 'step2'])
        ->name('pendaftaran.step2');

    Route::post('/step-2', [PendaftaranController::class, 'step2Store'])
        ->name('pendaftaran.step2.store');

    Route::get('/step-3', [PendaftaranController::class, 'step3'])
        ->name('pendaftaran.step3');

    Route::post('/step-3', [PendaftaranController::class, 'step3Store'])
        ->name('pendaftaran.step3.store');

    Route::match(
        ['get', 'delete'],
        '/step-3/{index}',
        [PendaftaranController::class, 'step3Remove']
    )->name('pendaftaran.step3.remove');

    Route::post('/step-3/next', [PendaftaranController::class, 'step3Next'])
        ->name('pendaftaran.step3.next');

    Route::get('/step-4', [PendaftaranController::class, 'step4'])
        ->name('pendaftaran.step4');

    Route::post('/step-4', [PendaftaranController::class, 'step4Store'])
        ->name('pendaftaran.step4.store');

    Route::match(
        ['get', 'delete'],
        '/step-4/{index}',
        [PendaftaranController::class, 'step4Remove']
    )->name('pendaftaran.step4.remove');

    Route::post('/step-4/next', [PendaftaranController::class, 'step4Next'])
        ->name('pendaftaran.step4.next');

    Route::get('/step-5', [PendaftaranController::class, 'step5'])
        ->name('pendaftaran.step5');

    Route::post('/step-5', [PendaftaranController::class, 'step5Store'])
        ->name('pendaftaran.step5.store');

    Route::get('/step-6', [PendaftaranController::class, 'step6'])
        ->name('pendaftaran.step6');

    Route::post('/step-6', [PendaftaranController::class, 'step6Store'])
        ->name('pendaftaran.step6.store');

    Route::match(
        ['get', 'delete'],
        '/step-6/{index}',
        [PendaftaranController::class, 'step6Remove']
    )->name('pendaftaran.step6.remove');

    Route::post('/step-6/next', [PendaftaranController::class, 'step6Next'])
        ->name('pendaftaran.step6.next');

    Route::get('/konfirmasi', [PendaftaranController::class, 'konfirmasi'])
        ->name('pendaftaran.konfirmasi');

    Route::post('/kirim', [PendaftaranController::class, 'kirim'])
        ->name('pendaftaran.kirim');

    Route::post('/simpan', [PendaftaranController::class, 'kirim'])
        ->name('pendaftaran.simpan');

    Route::get('/selesai', [PendaftaranController::class, 'selesai'])
        ->name('pendaftaran.selesai');
});


/*
|--------------------------------------------------------------------------
| CEK STATUS AK/I
|--------------------------------------------------------------------------
*/

Route::get('/cek-status', function () {
    return view('status.index');
})->name('status');

Route::post('/cek-status', [StatusController::class, 'cek'])
    ->name('status.cek');

Route::get('/cek-status/cetak', [StatusController::class, 'cetak'])
    ->name('status.pdf');


/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware('auth')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

            /*
        |--------------------------------------------------------------------------
        | KELOLA PENGGUNA
        |--------------------------------------------------------------------------
        */

        Route::middleware('role:admin')->group(function () {

            Route::resource('pengguna', UserController::class);

        });
        /*
        |--------------------------------------------------------------------------
        | DASHBOARD
        |--------------------------------------------------------------------------
        */

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');


        /*
        |--------------------------------------------------------------------------
        | LAPORAN DAN STATISTIK
        |--------------------------------------------------------------------------
        */

        Route::get('/laporan', [LaporanController::class, 'index'])
            ->name('laporan.index');

        Route::get('/laporan-aki', [LaporanAkiController::class, 'index'])
            ->name('laporan-aki.index');

        Route::get('/rekap-statistik', [RekapStatistikController::class, 'index'])
            ->name('rekap-statistik.index');


        /*
        |--------------------------------------------------------------------------
        | PROFIL ADMIN
        |--------------------------------------------------------------------------
        */

        Route::get('/profil', [ProfilAdminController::class, 'index'])
            ->name('profil.index');

        Route::put('/profil', [ProfilAdminController::class, 'update'])
            ->name('profil.update');


        /*
        |--------------------------------------------------------------------------
        | LOG AKTIVITAS
        |--------------------------------------------------------------------------
        */

        Route::get('/log-aktivitas', [LogAktivitasController::class, 'index'])
            ->name('log-aktivitas.index');


        /*
        |--------------------------------------------------------------------------
        | DAFTAR PENDAFTAR
        |--------------------------------------------------------------------------
        */

        Route::get('/pendaftar', [PendaftarController::class, 'index'])
            ->name('pendaftar.index');

        Route::get('/pendaftar/menunggu-verifikasi', [PendaftarController::class, 'menunggu'])
            ->name('pendaftar.menunggu');

        Route::get('/pendaftar/perlu-perbaikan', [PendaftarController::class, 'perbaikan'])
            ->name('pendaftar.perbaikan');

        Route::get('/pendaftar/menunggu-penerbitan', [PendaftarController::class, 'menungguPenerbitan'])
            ->name('pendaftar.menungguPenerbitan');

        Route::get('/pendaftar/aki-terbit', [PendaftarController::class, 'terbit'])
            ->name('pendaftar.terbit');

        Route::get('/pendaftar/ditolak', [PendaftarController::class, 'ditolak'])
            ->name('pendaftar.ditolak');


        /*
        |--------------------------------------------------------------------------
        | PENERBITAN AK/I
        |--------------------------------------------------------------------------
        */

        Route::post(
            '/pendaftar/{pencariKerja}/terbitkan',
            [AkiController::class, 'terbitkan']
        )->name('pendaftar.terbitkan');


        /*
        |--------------------------------------------------------------------------
        | VERIFIKASI PENDAFTAR
        |--------------------------------------------------------------------------
        */

        Route::post(
            '/pendaftar/{pencariKerja}/verifikasi',
            [PendaftarController::class, 'verifikasi']
        )->name('pendaftar.verifikasi');


        /*
        |--------------------------------------------------------------------------
        | HAPUS BANYAK DATA
        |--------------------------------------------------------------------------
        */

        Route::delete('/pendaftar', [PendaftarController::class, 'deleteSelected'])
            ->name('pendaftar.deleteSelected');


        /*
        |--------------------------------------------------------------------------
        | DETAIL PENDAFTAR
        |--------------------------------------------------------------------------
        */

        Route::get('/pendaftar/{pencariKerja}', [PendaftarController::class, 'show'])
            ->name('pendaftar.show');

        Route::delete('/pendaftar/{pencariKerja}', [PendaftarController::class, 'destroy'])
            ->name('pendaftar.destroy');


        /*
        |--------------------------------------------------------------------------
        | DOKUMEN PENDAFTAR
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/pendaftar/{pencariKerja}/dokumen/{dokumen}',
            [PendaftarController::class, 'dokumen']
        )->name('pendaftar.dokumen');

        Route::get(
            '/pendaftar/{pencariKerja}/dokumen/{dokumen}/file',
            [PendaftarController::class, 'dokumenFile']
        )->name('pendaftar.dokumen.file');

        Route::get(
            '/pendaftar/{pencariKerja}/dokumen/{dokumen}/download',
            [PendaftarController::class, 'downloadDokumen']
        )->name('pendaftar.dokumen.download');


        /*
        |--------------------------------------------------------------------------
        | DATA MASTER - PENDIDIKAN
        |--------------------------------------------------------------------------
        */

        Route::get('/pendidikan', [PendidikanController::class, 'index'])
            ->name('pendidikan.index');

        Route::post('/pendidikan', [PendidikanController::class, 'store'])
            ->name('pendidikan.store');

        Route::put('/pendidikan/{pendidikan}', [PendidikanController::class, 'update'])
            ->name('pendidikan.update');

        Route::delete('/pendidikan/{pendidikan}', [PendidikanController::class, 'destroy'])
            ->name('pendidikan.destroy');


        /*
        |--------------------------------------------------------------------------
        | DATA MASTER - JURUSAN
        |--------------------------------------------------------------------------
        */

        Route::get('/jurusan', [JurusanController::class, 'index'])
            ->name('jurusan.index');

        Route::post('/jurusan', [JurusanController::class, 'store'])
            ->name('jurusan.store');

        Route::put('/jurusan/{jurusan}', [JurusanController::class, 'update'])
            ->name('jurusan.update');

        Route::delete('/jurusan/{jurusan}', [JurusanController::class, 'destroy'])
            ->name('jurusan.destroy');


        /*
        |--------------------------------------------------------------------------
        | DATA MASTER - KEAHLIAN
        |--------------------------------------------------------------------------
        */

        Route::get('/keahlian', [KeahlianController::class, 'index'])
            ->name('keahlian.index');

        Route::post('/keahlian', [KeahlianController::class, 'store'])
            ->name('keahlian.store');

        Route::put('/keahlian/{keahlian}', [KeahlianController::class, 'update'])
            ->name('keahlian.update');

        Route::delete('/keahlian/{keahlian}', [KeahlianController::class, 'destroy'])
            ->name('keahlian.destroy');


        /*
        |--------------------------------------------------------------------------
        | DATA MASTER - AGAMA
        |--------------------------------------------------------------------------
        */

        Route::get('/agama', [AgamaController::class, 'index'])
            ->name('agama.index');

        Route::post('/agama', [AgamaController::class, 'store'])
            ->name('agama.store');

        Route::put('/agama/{agama}', [AgamaController::class, 'update'])
            ->name('agama.update');

        Route::delete('/agama/{agama}', [AgamaController::class, 'destroy'])
            ->name('agama.destroy');

    });
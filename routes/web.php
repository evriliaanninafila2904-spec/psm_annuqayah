<?php

use App\Http\Controllers\PendaftaranPaduanSuaraController;
use App\Http\Controllers\PeriodePendaftaranController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KegiatanController;
use App\Http\Controllers\MateriController;
use App\Http\Controllers\Lagu_ciptaController;
use App\Http\Controllers\DokumentasiController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\StrukturController;
use App\Http\Controllers\DevisiController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\ManajemenUser;
use App\Http\Controllers\UserLaguController;
use App\Models\PendaftaranPaduanSuara;
use App\Models\PeriodePendaftaran;
use Illuminate\Support\Facades\Auth;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
//  Route::get('/user/home', [HomeController::class, 'index'])->name('user.home');

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/struktur-anggota', [HomeController::class, 'struktur'])->name('struktur');

Auth::routes();
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin', [DashboardController::class, 'index'])->name('admin.home');
    Route::get('/admin/user-manajemen', [ManajemenUser::class, 'index'])->name('admin.user-manajemen');
    Route::get('/admin/user-manajemen/create-user', [ManajemenUser::class, 'create'])->name('admin.user-manajemen.create');
    Route::post('/admin/user-manajemen/create-user/store', [ManajemenUser::class, 'store'])->name('admin.user-manajemen.store');
    Route::get('/admin/user-manajemen/{user}/edit', [ManajemenUser::class, 'edit'])->name('admin.user-manajemen.edit');
    Route::put('/admin/user-manajemen/{user}', [ManajemenUser::class, 'update'])->name('admin.user-manajemen.update');
    Route::delete('/admin/user-manajemen/{user}/delete', [ManajemenUser::class, 'destroy'])->name('admin.user-manajemen.delete');

    Route::get('admin/kegiatan', [KegiatanController::class, 'index'])->name('kegiatan');
    Route::post('admin/kegiatan/store', [KegiatanController::class, 'store'])->name('kegiatan.store');
    Route::get('admin/kegiatan/{id}/edit', [KegiatanController::class, 'edit'])->name('kegiatan.edit');
    Route::put('admin/kegiatan/update/{id}', [KegiatanController::class, 'update'])->name('kegiatan.update');
    Route::delete('admin/kegiatan/{id}', [KegiatanController::class, 'destroy'])->name('kegiatan.destroy');

    Route::get('admin/materi', [MateriController::class, 'index'])->name('materi');
    Route::post('admin/materi/store', [MateriController::class, 'store'])->name('materi.store');
    Route::get('admin/materi/{id}/edit', [MateriController::class, 'edit'])->name('materi.edit');
    Route::put('admin/materi/update/{id}', [MateriController::class, 'update'])->name('materi.update');
    Route::delete('admin/materi/{id}', [MateriController::class, 'destroy'])->name('materi.destroy');

    Route::get('admin/lagu_cipta', [Lagu_ciptaController::class, 'index'])->name('lagu_cipta');
    Route::post('admin/lagu_cipta/store', [Lagu_ciptaController::class, 'store'])->name('lagu_cipta.store');
    Route::get('admin/lagu_cipta/{id}/edit', [Lagu_ciptaController::class, 'edit'])->name('lagu_cipta.edit');
    Route::put('admin/lagu_cipta/update/{id}', [Lagu_ciptaController::class, 'update'])->name('lagu_cipta.update');
    Route::delete('admin/lagu_cipta/{id}', [Lagu_ciptaController::class, 'destroy'])->name('lagu_cipta.destroy');

    Route::get('admin/dokumentasi', [DokumentasiController::class, 'index'])->name('dokumentasi');
    Route::post('admin/dokumentasi/store', [DokumentasiController::class, 'store'])->name('dokumentasi.store');
    Route::get('admin/dokumentasi/{id}/edit', [DokumentasiController::class, 'edit'])->name('dokumentasi.edit');
    Route::put('admin/dokumentasi/update/{id}', [DokumentasiController::class, 'update'])->name('dokumentasi.update');
    Route::delete('admin/dokumentasi/{id}', [DokumentasiController::class, 'destroy'])->name('dokumentasi.destroy');

    Route::get('admin/anggota/pendaftar-baru', [PendaftaranPaduanSuaraController::class, 'index'])->name('admin.pendaftar-baru');

    // Routes untuk pengaturan periode pendaftaran
    Route::middleware(['registration.open'])->group(function () {

        Route::prefix('admin/pendaftaran')->name('admin.pendaftaran.')->group(function () {
            Route::get('/setting', [PeriodePendaftaranController::class, 'index'])->name('setting.index');
            Route::post('/setting', [PeriodePendaftaranController::class, 'store'])->name('setting.store');
            Route::put('/setting/{id}', [PeriodePendaftaranController::class, 'update'])->name('setting.update');
            Route::delete('/setting/{id}/destroy', [PeriodePendaftaranController::class, 'destroy'])->name('setting.destroy');
            Route::post('/setting/{id}/toggle-status', [PeriodePendaftaranController::class, 'toggleStatus'])->name('setting.toggle-status');
        });
    });
    Route::patch('admin/anggota/pendaftar-baru/{id}/update', [PendaftaranPaduanSuaraController::class, 'updateStatus'])->name('admin.pendaftar-baru.updateStatus');
    Route::patch('admin/anggota/pendaftar-baru/{id}/keluarkan', [AnggotaController::class, 'keluarkan'])->name('admin.pendaftar-baru.keluarkan');
    Route::delete('admin/anggota/pendaftar-baru/{id}/destroy', [PendaftaranPaduanSuara::class, 'destroy'])->name('admin.pendaftar-baru.destroy');

    Route::get('admin/anggota', [AnggotaController::class, 'index'])->name('anggota');
    Route::get('admin/anggota/create', [AnggotaController::class, 'create'])->name('anggota.create');
    Route::post('admin/anggota/store', [AnggotaController::class, 'store']);
    Route::get('admin/anggota/{id}/edit', [AnggotaController::class, 'edit']);
    Route::put('admin/anggota/update/{id}', [AnggotaController::class, 'update']);
    Route::delete('admin/anggota/destroy/{id}', [AnggotaController::class, 'destroy']);

    Route::get('/admin/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi');
    Route::post('/admin/notifikasi/kirim', [NotifikasiController::class, 'kirim'])->name('notifikasi.kirim');

    Route::get('admin/struktur', [App\Http\Controllers\StrukturController::class, 'index'])->name('struktur');
    Route::get('admin/struktur/create', [App\Http\Controllers\StrukturController::class, 'create'])->name('struktur.create');
    Route::post('admin/struktur/store', [App\Http\Controllers\StrukturController::class, 'store'])->name('struktur.store');
    Route::get('admin/struktur/{id}/edit', [App\Http\Controllers\StrukturController::class, 'edit'])->name('struktur.edit');
    Route::put('admin/struktur/update/{id}', [App\Http\Controllers\StrukturController::class, 'update'])->name('struktur.update');
    Route::delete('admin/struktur/{id}', [App\Http\Controllers\StrukturController::class, 'destroy'])->name('struktur.destroy');

    Route::get('admin/devisi', [App\Http\Controllers\DevisiController::class, 'index'])->name('devisi');
    Route::get('admin/devisi/create', [App\Http\Controllers\DevisiController::class, 'create'])->name('devisi.create');
    Route::post('admin/devisi/store', [App\Http\Controllers\DevisiController::class, 'store'])->name('devisi.store');
    Route::get('admin/devisi/{id}/edit', [App\Http\Controllers\DevisiController::class, 'edit'])->name('devisi.edit');
    Route::put('admin/devisi/update/{id}', [App\Http\Controllers\DevisiController::class, 'update'])->name('devisi.update');
    Route::delete('admin/devisi/{id}', [App\Http\Controllers\DevisiController::class, 'destroy'])->name('devisi.destroy');

    // Uncomment the following lines if you have user management routes
    // Route::get('admin/user', [DashboardController::class, 'user'])->name('user');
    // Route::get('admin/user/{id}/edit', [DashboardController::class, 'editUser'])->name('user.edit');
    // Route::put('admin/user/update/{id}', [DashboardController::class, 'updateUser'])->name('user.update');
    // Route::delete('admin/user/{id}', [DashboardController::class, 'destroyUser'])->name('user.destroy');
    // Route::get('admin/notifikasi', [DashboardController::class, 'notifikasi'])->name('notifikasi');
    // Route::post('admin/notifikasi/store', [DashboardController::class, 'storeNotifikasi'])->name('notifikasi.store');
    // Route::get('admin/notifikasi/{id}/edit', [DashboardController::class, 'editNotifikasi'])->name('notifikasi.edit');
    // Route::put('admin/notifikasi/update/{id}', [DashboardController::class, 'updateNotifikasi'])->name('notifikasi.update');
    // Route::delete('admin/notifikasi/{id}', [DashboardController::class, 'destroyNotifikasi'])->name('notifikasi.destroy');
});

// ================== USER ROUTES ==================
Route::middleware(['auth', 'role:anggota'])->group(function () {
    Route::get('/user/home', [HomeController::class, 'index'])->name('user.home');
    Route::get('/user/jadwal', [JadwalController::class, 'index'])->name('jadwal');
    Route::get('/user/lagu_cipta', [UserLaguController::class, 'index'])->name(name: 'lagu');
    Route::get('/user/pendaftaran-paduan-suara', [PendaftaranPaduanSuaraController::class, 'create'])->name('pendaftaran');
    Route::post('/user/pendaftaran-paduan-suara/store', [PendaftaranPaduanSuaraController::class, 'store'])->name('pendaftaran.store');
});

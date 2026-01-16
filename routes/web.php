<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TamuController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PublicTamuController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. Redirect Halaman Utama ke Login 🚪
Route::get('/', function () {
    // Kita arahkan ke rute bernama 'login' yang ada di bawah
    return redirect()->route('login');
});

 // Route untuk Tamu LPSE (Tanpa Login)
Route::get('/scan-layanan', [PublicTamuController::class, 'create'])->name('public.tamu.create');
Route::post('/scan-layanan', [PublicTamuController::class, 'store'])->name('public.tamu.store');
Route::get('/terima-kasih', [PublicTamuController::class, 'success'])->name('public.tamu.success');

// 2. Rute Autentikasi (Belum Login) 🔑
Route::middleware('guest')->group(function () {
    // Nama rute di sini adalah 'login'
    Route::get('auth/login', [LoginController::class, 'index'])->name('login');
    Route::post('auth/login', [LoginController::class, 'login'])->name('login.post');
});

// 3. Rute yang Membutuhkan Login (Auth) 🔒
Route::middleware('auth')->group(function () {
    
    // Proses Logout
    Route::post('auth/logout', [LoginController::class, 'logout'])->name('logout');

    // Dashboard Utama 🖥️
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Manajemen Tamu 📝
    Route::prefix('tamu')->name('tamu.')->group(function () {
        Route::get('/laporan', [TamuController::class, 'laporan'])->name('laporan');
        Route::post('/cetak-excel', [TamuController::class, 'cetakExcel'])->name('cetak_excel');
        Route::post('/cetak-pdf', [TamuController::class, 'cetakLaporan'])->name('cetak_pdf');
        Route::patch('/{id}/update-status', [TamuController::class, 'updateStatus'])->name('updateStatus');
    });


Route::middleware(['auth'])->group(function () {
    // ... rute lainnya ...
// Route Profile (Hanya bisa diakses via Navbar nantinya)
    Route::get('/profile', [UserController::class, 'profile'])->name('users.profile');

    // Route untuk menampilkan halaman edit profil & upload foto
    Route::get('/profile/edit', [UserController::class, 'edit_profile'])->name('users.edit_profile');
    // Kita gunakan resource agar otomatis mencakup index, create, store, edit, update, destroy
    Route::resource('users', UserController::class)->names([
        'index' => 'users.index',
        'create' => 'users.create',
        'store' => 'users.store',
        'show'    => 'users.show',
        'edit' => 'users.edit',
        'update' => 'users.update',
        'destroy' => 'users.destroy',
    ]);
});

    Route::resource('tamu', TamuController::class);

   
});
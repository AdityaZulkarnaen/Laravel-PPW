<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JobsController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\SendEmailController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/contoh', [JobsController::class, 'contoh'])->name('contoh');

Route::get('/admin', function () {
    return 'Halaman Admin';
})->middleware('isAdmin')->name('admin');

// Route Admin - Kelola User (hanya admin)
Route::middleware(['auth', 'isAdmin'])->group(function () {
    Route::get('/admin/users', [AdminUserController::class, 'index'])->name('admin.users');
    Route::put('/admin/users/{id}/role', [AdminUserController::class, 'updateRole'])->name('admin.users.role');
    Route::delete('/admin/users/{id}', [AdminUserController::class, 'destroy'])->name('admin.users.destroy');
});

Route::get('/send-email', [SendEmailController::class, 'sendEmail'])->name('send.email');
Route::get('/kirim-email', [SendEmailController::class, 'sendEmail'])->name('kirim-email');

Route::post('/post-email', [SendEmailController::class, 'postEmail'])->name('post-email');

// Route untuk halaman lowongan
Route::get('/jobs', function () {
    return 'Halaman belum tersedia.';
})->name('jobs');

// Route untuk halaman perusahaan
Route::get('/companies', function () {
    return 'Halaman belum tersedia.';
})->name('companies');

// Route untuk halaman applications - hanya admin yang bisa akses
Route::get('/applications', function () {
    return 'Halaman Applications - Hanya Admin';
})->middleware(['auth', 'isAdmin'])->name('applications');

// Route yang memerlukan autentikasi
Route::middleware(['auth'])->group(function () {

    // Route untuk halaman tersimpan/bookmark
    Route::get('/bookmarks', function () {
        return 'Halaman belum tersedia.';
    })->name('bookmarks');

    // Route untuk halaman notifikasi
    Route::get('/notifications', function () {
        return 'Halaman belum tersedia.';
    })->name('notifications');
    
    // Route untuk halaman post job (posting lowongan)
    Route::get('/post-job', function () {
        return 'Halaman belum tersedia.';
    })->name('post-job');

    // Route untuk halaman kelola lowongan
    Route::get('/my-jobs', function () {
        return 'Halaman belum tersedia.';
    })->name('my-jobs');

    // Route untuk halaman pelamar
    Route::get('/applicants', function () {
        return 'Halaman belum tersedia.';
    })->name('applicants');
});

// Route untuk Authentication
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/signup', [AuthController::class, 'showSignup'])->name('signup');
Route::post('/signup', [AuthController::class, 'signup'])->name('signup.post');

// Logout route (harus authenticated)
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Profile routes (harus authenticated)
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
});


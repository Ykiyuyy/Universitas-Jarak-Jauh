<?php

use App\Http\Controllers\Admin\AnnouncementController as AdminAnnouncementController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\FaqCategoryController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\StudyProgramController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\HelpController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/profil', [PageController::class, 'profil'])->name('profil');
Route::get('/program-studi', [PageController::class, 'programStudi'])->name('program-studi');
Route::get('/fasilitas', [PageController::class, 'fasilitas'])->name('fasilitas');

Route::get('/berita', [NewsController::class, 'index'])->name('berita.index');
Route::get('/berita/{slug}', [NewsController::class, 'show'])->name('berita.show');

Route::get('/pengumuman', [AnnouncementController::class, 'index'])->name('pengumuman.index');
Route::get('/pengumuman/{slug}', [AnnouncementController::class, 'show'])->name('pengumuman.show');

Route::get('/bantuan', [HelpController::class, 'index'])->name('bantuan.index');
Route::get('/bantuan/{slug}', [HelpController::class, 'show'])->name('bantuan.show');

// Autentikasi: hanya login & logout. Tidak ada registrasi publik.
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// Area admin: wajib login.
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // Modul yang boleh dikelola admin dan editor (dijaga Policy masing-masing).
    Route::resource('/berita', AdminNewsController::class)->parameter('berita', 'news')->except(['show']);
    Route::resource('/pengumuman', AdminAnnouncementController::class)->parameter('pengumuman', 'announcement')->except(['show']);
    Route::resource('/kategori-faq', FaqCategoryController::class)->parameter('kategori-faq', 'faqCategory')->except(['show']);
    Route::resource('/faq', FaqController::class)->parameter('faq', 'faq')->except(['show']);

    // Modul khusus admin (middleware role + Policy).
    Route::middleware('role:admin')->group(function (): void {
        Route::resource('/pengguna', UserController::class)->parameter('pengguna', 'user')->except(['show']);

        Route::get('/halaman', [AdminPageController::class, 'index'])->name('halaman.index');
        Route::get('/halaman/{page}/edit', [AdminPageController::class, 'edit'])->name('halaman.edit');
        Route::put('/halaman/{page}', [AdminPageController::class, 'update'])->name('halaman.update');

        Route::resource('/program-studi', StudyProgramController::class)->parameter('program-studi', 'studyProgram')->except(['show']);
        Route::resource('/fasilitas', FacilityController::class)->parameter('fasilitas', 'facility')->except(['show']);
    });
});

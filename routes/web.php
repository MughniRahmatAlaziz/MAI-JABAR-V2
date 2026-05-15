<?php

use App\Models\Post;
use App\Models\Product;
use App\Models\Partnership;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Api\LocationController;
use App\Http\Controllers\Public\RegisterController;
// Ini Dashboard Controller untuk MEMBER
use App\Http\Controllers\Member\DashboardController;
use App\Http\Controllers\Public\PublicContentController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;

// 🔥 TAMBAHKAN 'USE' CONTROLLER UNTUK KOORDINATOR DI SINI
use App\Http\Controllers\Koordinator\DashboardController as KoordinatorDashboardController;
use App\Http\Controllers\Koordinator\MemberRegistrationController;
use App\Http\Controllers\Koordinator\ReportController;

Route::get('/storage-link', function () {
    Artisan::call('storage:link');
    return 'Storage linked successfully.';
});


Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/tentang-kami', function () {
    return view('public.about');
})->name('about');


Route::get('/produk', [PublicContentController::class, 'showProducts'])->name('products.index');
Route::get('/berita', [PublicContentController::class, 'showPostsByCategory'])->defaults('category', 'Berita')->name('posts.berita');
Route::get('/agenda', [PublicContentController::class, 'showPostsByCategory'])->defaults('category', 'Agenda')->name('posts.agenda');
Route::get('/inovasi', [PublicContentController::class, 'showPostsByCategory'])->defaults('category', 'Inovasi')->name('posts.inovasi');
Route::get('/posts/{post:slug}', [PublicContentController::class, 'showPostDetail'])->name('posts.show');
Route::get('/recommended-businesses', [LocationController::class, 'findRecommended']);


Route::middleware('guest')->group(function () {
    Route::get('register', [RegisterController::class, 'create'])->name('register');
    Route::post('register', [RegisterController::class, 'store']);
    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);
});

// 🔥 MODIFIKASI GRUP INI JADI KHUSUS MEMBER
// Kita tambahin prefix 'member' dan name 'member.'
Route::middleware('auth')->prefix('member')->name('member.')->group(function () {
    // Rute ini namanya jadi 'member.dashboard', sesuai controller login
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::post('/dashboard/production', [DashboardController::class, 'storeProduction'])->name('dashboard.production.store');

    // Proses simpan/pengajuan usaha baru dari dashboard
    Route::post('/dashboard/businesses', [DashboardController::class, 'storeNewBusiness'])->name('dashboard.business.store');
});

// 🔥 TAMBAHKAN GRUP RUTE BARU INI UNTUK KOORDINATOR
Route::middleware(['auth'])->prefix('koordinator')->name('koordinator.')->group(function () {

    // Ini rute yang error tadi. Sekarang namanya jadi 'koordinator.dashboard'
    Route::get('/dashboard', [KoordinatorDashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/usaha/tambah', [UsahaController::class, 'create'])->name('koordinator.usaha.create');
    Route::post('/usaha/store', [UsahaController::class, 'store'])->name('koordinator.usaha.store');

    // Rute-rute lain dari controller koordinator lo
    Route::post('/member/register', [MemberRegistrationController::class, 'store'])
        ->name('member.store');

    Route::get('/report/template', [ReportController::class, 'downloadTemplate'])
        ->name('report.template');

    Route::post('/report/upload', [ReportController::class, 'uploadReport'])
        ->name('report.upload');
});


// 🔥 Rute logout kita pisahin di grup auth sendiri biar bisa diakses semua role
Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});

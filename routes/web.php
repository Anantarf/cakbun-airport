<?php

use App\Http\Controllers\Admin\AirlineController as AdminAirlineController;
use App\Http\Controllers\Admin\AirportStatController as AdminAirportStatController;
use App\Http\Controllers\Admin\AnnouncementController as AdminAnnouncementController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\AwardController as AdminAwardController;
use App\Http\Controllers\Admin\ContactMessageController as AdminContactMessageController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\FacilityController as AdminFacilityController;
use App\Http\Controllers\Admin\FlightScheduleController as AdminFlightScheduleController;
use App\Http\Controllers\Admin\MediaController as AdminMediaController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\PpidDocumentController as AdminPpidDocumentController;
use App\Http\Controllers\Admin\RedirectController as AdminRedirectController;
use App\Http\Controllers\Admin\SiteSettingController as AdminSiteSettingController;
use App\Http\Controllers\Admin\SurveyReportController as AdminSurveyReportController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\FlightScheduleController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\PreviewController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\WeatherController;
use Illuminate\Support\Facades\Route;

// Homepage
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/weather', WeatherController::class)->name('weather');
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');

// Search (with rate limit)
Route::get('/search', [SearchController::class, 'index'])
    ->middleware('throttle:search')
    ->name('search');

// Jadwal Penerbangan
Route::get('/jadwal-penerbangan', [FlightScheduleController::class, 'index'])->name('flights.index');
Route::redirect('/penerbangan', '/jadwal-penerbangan', 301);
Route::redirect('/idpas', '/pengajuan-pas-bandara', 301);

// Kontak (with rate limit on POST)
Route::get('/kontak', [ContactController::class, 'index'])->name('contact.index');
Route::post('/kontak', [ContactController::class, 'store'])
    ->middleware('throttle:contact-form')
    ->name('contact.store');

Route::get('/preview/berita/{post}', [PreviewController::class, 'post'])
    ->middleware('signed')
    ->name('posts.preview');

Route::get('/preview/halaman/{page}', [PreviewController::class, 'page'])
    ->middleware('signed')
    ->name('pages.preview');

// Berita
Route::prefix('berita')->name('posts.')->group(function () {
    Route::get('/', [PostController::class, 'index'])->name('index');
    Route::get('/{slug}', [PostController::class, 'show'])->name('show');
});

// PPID (nested per docs/archive/SITEMAP LARAVEL.md, must come before the catch-all below)
Route::get('/ppid/{sub?}', [PageController::class, 'ppid'])->name('ppid.show');
Route::redirect('/informasi/berkala', '/ppid/informasi-berkala', 301);
Route::redirect('/informasi/setiap-saat', '/ppid/informasi-setiap-saat', 301);
Route::redirect('/informasi/serta-merta', '/ppid/informasi-serta-merta', 301);

// FAQ
Route::view('/faq', 'faq')->name('faq');

// Admin Panel (Custom Blade + Tailwind + Alpine)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.store');

    Route::middleware('admin.access')->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::resource('posts', AdminPostController::class)->except(['show']);
        Route::resource('pages', AdminPageController::class)->except(['show']);
        Route::resource('flights', AdminFlightScheduleController::class)->except(['show']);
        Route::resource('facilities', AdminFacilityController::class)->except(['show']);
        Route::resource('airlines', AdminAirlineController::class)->except(['show']);
        Route::resource('announcements', AdminAnnouncementController::class)->except(['show']);
        Route::resource('awards', AdminAwardController::class)->except(['show']);
        Route::resource('stats', AdminAirportStatController::class)->except(['show']);
        Route::resource('ppid', AdminPpidDocumentController::class)->except(['show']);
        Route::resource('messages', AdminContactMessageController::class)->only(['index', 'show', 'update', 'destroy']);
        Route::resource('surveys', AdminSurveyReportController::class)->except(['show']);
        Route::resource('media', AdminMediaController::class)->except(['show']);
        Route::resource('redirects', AdminRedirectController::class)->except(['show']);
        Route::resource('users', AdminUserController::class)->except(['show']);
        Route::get('/settings', [AdminSiteSettingController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [AdminSiteSettingController::class, 'update'])->name('settings.update');
    });
});

// Halaman Statis (Catch-all for pages, should be at the bottom)
Route::get('/{slug}', [PageController::class, 'show'])->name('pages.show');

// Old multi-segment URLs that match no route above (e.g. trailing slashes,
// old nested paths) - checked against the redirects table, then 404.
Route::fallback([PageController::class, 'fallback']);

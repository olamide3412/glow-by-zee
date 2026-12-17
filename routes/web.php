<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ImageUploadController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Public\BookingController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\PageController;
use App\Http\Controllers\Public\ServiceController;
use App\Http\Controllers\Public\SitemapController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\TestimonyController;
use Illuminate\Support\Facades\Route;

// ── Public Routes ───────────────────────────────────────────────────────────
Route::get('/', HomeController::class)->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [PageController::class, 'submitContact'])->name('contact.store');
Route::post('/contact/submit', [PageController::class, 'submitContact'])->name('contact.submit');
Route::get('/faq', [PageController::class, 'faq'])->name('faq');

// Treatments / Services
Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
Route::get('/services/{slug}', [ServiceController::class, 'show'])->name('services.show');

// Book a Consultation / Appointment (canonical /book)
Route::get('/book', [BookingController::class, 'create'])->name('booking.create');
Route::post('/book', [BookingController::class, 'store'])->name('booking.store');

// Legacy URL redirects -> /book
Route::permanentRedirect('/book-installation', '/book')->name('bookings.create');
Route::permanentRedirect('/book-appointment', '/book')->name('book-appointment');
Route::permanentRedirect('/appointments', '/book')->name('appointments.index');
Route::permanentRedirect('/request-quote', '/book')->name('quotes.create');
Route::permanentRedirect('/quote', '/book')->name('quote.create');

// Blog & Testimonials (hidden from nav when empty)
Route::get('/blog', [BlogController::class, 'publicIndex'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'publicShow'])->name('blog.show');
Route::get('/testimonials', [TestimonyController::class, 'publicIndex'])->name('testimonials.index');
Route::post('/testimonials', [TestimonyController::class, 'publicStore'])->name('testimonials.store');

// Legal Pages (UK)
Route::get('/privacy-policy', fn () => app(PageController::class)->legal('privacy-policy'))->name('pages.privacy');
Route::get('/terms', fn () => app(PageController::class)->legal('terms'))->name('pages.terms');

// Sitemap & Robots
Route::get('/sitemap.xml', [SitemapController::class, 'sitemap'])->name('sitemap');
Route::get('/video-sitemap.xml', [SitemapController::class, 'videoSitemap'])->name('sitemap.video');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');

// ── Auth Routes ─────────────────────────────────────────────────────────────
Route::get('/login', [AuthController::class, 'showLinkRequestForm'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ── Staff / Admin Routes ────────────────────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Image Upload
    Route::post('/admin/upload-image', [ImageUploadController::class, 'store'])->name('admin.upload-image');
    Route::post('/admin/upload-media', [ImageUploadController::class, 'uploadMedia'])->name('admin.upload-media');

    // Admin Blog
    Route::get('/admin/blog', [BlogController::class, 'index'])->name('admin.blog.index');
    Route::get('/admin/blog/create', [BlogController::class, 'create'])->name('admin.blog.create');
    Route::post('/admin/blog', [BlogController::class, 'store'])->name('admin.blog.store');
    Route::get('/admin/blog/{blog}/edit', [BlogController::class, 'edit'])->name('admin.blog.edit');
    Route::put('/admin/blog/{blog}', [BlogController::class, 'update'])->name('admin.blog.update');
    Route::delete('/admin/blog/{blog}', [BlogController::class, 'destroy'])->name('admin.blog.destroy');

    // Admin Testimonials
    Route::get('/admin/testimonials', [TestimonyController::class, 'index'])->name('admin.testimonials.index');
    Route::patch('/admin/testimonials/{testimony}/approve', [TestimonyController::class, 'approve'])->name('admin.testimonials.approve');
    Route::patch('/admin/testimonials/{testimony}/reject', [TestimonyController::class, 'reject'])->name('admin.testimonials.reject');
    Route::delete('/admin/testimonials/{testimony}', [TestimonyController::class, 'destroy'])->name('admin.testimonials.destroy');

    // Admin Settings
    Route::get('/admin/settings', [SettingController::class, 'index'])->name('admin.settings.index');
    Route::post('/admin/settings', [SettingController::class, 'update'])->name('admin.settings.update');

    // Admin Profile
    Route::get('/admin/profile', [ProfileController::class, 'edit'])->name('admin.profile.edit');
    Route::put('/admin/profile', [ProfileController::class, 'update'])->name('admin.profile.update');
});

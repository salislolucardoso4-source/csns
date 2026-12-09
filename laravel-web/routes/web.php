<?php

use App\Http\Controllers\Front\FrontController;
use App\Http\Middleware\SetLocale;
use Illuminate\Support\Facades\Route;

// Language Switcher (en = default, tet, pt, id)
Route::get('/lang/{locale}', function (string $locale) {
    if (array_key_exists($locale, SetLocale::SUPPORTED)) {
        session(['locale' => $locale]);
    }

    return back();
})->name('lang.switch');

// Home
Route::get('/', [FrontController::class, 'home'])->name('front.home');

// Products / Catalog (supports both /products and /katalog)
Route::get('/products', [FrontController::class, 'catalog'])->name('front.catalog');
Route::get('/katalog', [FrontController::class, 'catalog']);
Route::get('/products/{slug}', [FrontController::class, 'productDetail'])->name('front.product.show');
Route::get('/katalog/{slug}', [FrontController::class, 'productDetail']);

// Company & Services
Route::get('/services', [FrontController::class, 'services'])->name('front.services');
Route::get('/services/{slug}', [FrontController::class, 'serviceDetail'])->name('front.service.show');
Route::get('/layanan/{slug}', [FrontController::class, 'serviceDetail']);
Route::get('/teams', [FrontController::class, 'teams'])->name('front.teams');
Route::get('/faqs', [FrontController::class, 'faqs'])->name('front.faqs');

// Careers, Blog, Testimonials, Dynamic Pages
Route::get('/careers', [FrontController::class, 'careers'])->name('front.careers');
Route::get('/blog', [FrontController::class, 'blog'])->name('front.blog');
Route::get('/blog/{slug}', [FrontController::class, 'blogDetail'])->name('front.blog.show');
Route::get('/testimonials', [FrontController::class, 'testimonials'])->name('front.testimonials');
Route::get('/pages/{slug}', [FrontController::class, 'page'])->name('front.page');

// Contact & Consultation
Route::get('/contact', [FrontController::class, 'consultation'])->name('front.consultation');
Route::get('/konsultasi', [FrontController::class, 'consultation']);

// Newsletter Subscribe (saves directly to cms_records -> Admin Newsletters)
Route::post('/newsletter/subscribe', [FrontController::class, 'subscribeNewsletter'])->name('front.newsletter.subscribe');

require __DIR__.'/admin.php';

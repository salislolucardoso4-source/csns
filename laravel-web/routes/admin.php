<?php

use App\Http\Controllers\Admin\AppearanceController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CmsRecordController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\PlatformController;
use App\Http\Controllers\Admin\PortfolioController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\RfqController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\TestimonialController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->prefix('admin')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('admin.login.submit');
});

Route::post('/admin/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('admin.logout');

Route::middleware(['auth', 'role:super_admin,sales,editor'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Contact / RFQ Inquiries
        Route::middleware('role:super_admin,sales')->group(function () {
            Route::get('rfqs', [RfqController::class, 'index'])->name('rfqs.index');
            Route::get('rfqs/{rfq}', [RfqController::class, 'show'])->name('rfqs.show');
            Route::patch('rfqs/{rfq}/status', [RfqController::class, 'updateStatus'])->name('rfqs.update-status');
        });

        // Ecommerce, Business Services, Testimonials, & Generic CMS Modules
        Route::middleware('role:super_admin,editor')->group(function () {
            Route::resource('products', ProductController::class)->except(['show']);
            Route::resource('services', ServiceController::class)->except(['show']);
            Route::resource('portfolios', PortfolioController::class)->except(['show']);
            Route::resource('testimonials', TestimonialController::class)->except(['show']);

            // Dynamic CMS Modules (pages, blog, payments, careers, teams, announcements, faqs, newsletters, locations)
            Route::prefix('cms/{module}')->name('cms.')->group(function () {
                Route::get('/', [CmsRecordController::class, 'index'])->name('index');
                Route::get('/create', [CmsRecordController::class, 'create'])->name('create');
                Route::post('/', [CmsRecordController::class, 'store'])->name('store');
                Route::get('/{record}/edit', [CmsRecordController::class, 'edit'])->name('edit');
                Route::put('/{record}', [CmsRecordController::class, 'update'])->name('update');
                Route::delete('/{record}', [CmsRecordController::class, 'destroy'])->name('destroy');
            });

            // Media Library
            Route::get('media', [PlatformController::class, 'media'])->name('media.index');
            Route::post('media', [PlatformController::class, 'uploadMedia'])->name('media.upload');
        });

        // Platform & Settings (Super Admin)
        Route::middleware('role:super_admin')->group(function () {
            // Dedicated Appearance -> Menus CRUD (with Bulk Actions)
            Route::post('appearance/menus/bulk', [MenuController::class, 'bulkAction'])->name('menus.bulk');
            Route::resource('appearance/menus', MenuController::class)->except(['show'])->names('menus');

            Route::get('appearance', fn () => redirect()->route('admin.appearance.show', 'themes'))->name('appearance.index');
            Route::get('appearance/{section}', [AppearanceController::class, 'show'])->name('appearance.show');
            Route::put('appearance/{section}', [AppearanceController::class, 'update'])->name('appearance.update');

            Route::get('plugins', [PlatformController::class, 'plugins'])->name('plugins.index');
            Route::get('tools', [PlatformController::class, 'tools'])->name('tools.index');
            Route::post('tools/cache-clear', [PlatformController::class, 'clearCache'])->name('tools.cache-clear');
            Route::get('tools/export-json', [PlatformController::class, 'exportJson'])->name('tools.export-json');
            Route::post('tools/import-json', [PlatformController::class, 'importJson'])->name('tools.import-json');
            Route::get('administration', [PlatformController::class, 'administration'])->name('administration.index');

            Route::get('settings', [SettingController::class, 'edit'])->name('settings.edit');
            Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
        });
    });

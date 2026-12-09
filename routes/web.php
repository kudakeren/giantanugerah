<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SeoController;
use App\Http\Middleware\EnsureAdmin;
use App\Http\Middleware\NegotiateLocale;
use App\Http\Middleware\SetLocale;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

Route::get('/', fn () => null)->middleware(NegotiateLocale::class);
Route::get('/robots.txt', [SeoController::class, 'robots']);
Route::get('/sitemap.xml', [SeoController::class, 'sitemap']);

/* ---------------- Public site (/id, /en) ---------------- */
Route::prefix('{locale}')->where(['locale' => 'id|en'])->middleware(SetLocale::class)->group(function () {
    Route::get('/', [PageController::class, 'home'])->name('home');
    Route::get('/products', [PageController::class, 'products'])->name('products');
    Route::get('/products/{brand:slug}', [PageController::class, 'brand'])->name('brand')->where('brand', '[a-z0-9-]+');
    Route::get('/services', [PageController::class, 'services'])->name('services');
    Route::get('/about', [PageController::class, 'about'])->name('about');
    Route::get('/contact', [PageController::class, 'contact'])->name('contact');
    Route::post('/contact', [InquiryController::class, 'store'])->middleware('throttle:inquiry')->name('inquiry.store');
    Route::get('/articles', [ArticleController::class, 'index'])->name('articles');
    Route::get('/articles/{article:slug}', [ArticleController::class, 'show'])->name('article')->where('article', '[a-z0-9-]+');
});

/* ---------------- Admin CMS ---------------- */
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [Admin\AuthController::class, 'show'])->name('login');
    Route::post('/login', [Admin\AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.post');

    Route::middleware(EnsureAdmin::class)->group(function () {
        Route::post('/logout', [Admin\AuthController::class, 'logout'])->name('logout');
        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/account', [Admin\AccountController::class, 'edit'])->name('account');
        Route::put('/account', [Admin\AccountController::class, 'update'])->name('account.update');
        Route::get('/settings', [Admin\SettingController::class, 'edit'])->name('settings');
        Route::put('/settings', [Admin\SettingController::class, 'update'])->name('settings.update');

        Route::get('/inquiries', [Admin\InquiryController::class, 'index'])->name('inquiries.index');
        Route::get('/inquiries/export', [Admin\InquiryController::class, 'export'])->name('inquiries.export');
        Route::get('/inquiries/{inquiry}', [Admin\InquiryController::class, 'show'])->name('inquiries.show')->whereNumber('inquiry');
        Route::put('/inquiries/{inquiry}', [Admin\InquiryController::class, 'update'])->name('inquiries.update')->whereNumber('inquiry');
        Route::delete('/inquiries/{inquiry}', [Admin\InquiryController::class, 'destroy'])->name('inquiries.destroy')->whereNumber('inquiry');

        foreach (['slides' => Admin\SlideController::class, 'brands' => Admin\BrandController::class, 'products' => Admin\ProductController::class,
            'services' => Admin\ServiceController::class, 'articles' => Admin\ArticleController::class, 'clients' => Admin\ClientController::class] as $name => $controller) {
            Route::resource($name, $controller)->except('show')->whereNumber(Str::singular($name));
        }
    });
});

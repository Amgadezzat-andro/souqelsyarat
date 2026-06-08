<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\CarController;
use App\Http\Controllers\OfferController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\InstallmentController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\SearchController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\App;

// Language Switcher
Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['en', 'ar'])) {
        session(['locale' => $locale]);
    }
    return redirect()->back();
})->name('lang.switch');

// Public Pages
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [PageController::class, 'submitContact'])->name('contact.submit');
Route::get('/map', [PageController::class, 'map'])->name('map');
Route::get('/privacy-policy', [PageController::class, 'privacyPolicy'])->name('privacy-policy');
Route::get('/terms-buy', [PageController::class, 'buyTerms'])->name('terms-buy');
Route::get('/terms-sell', [PageController::class, 'sellTerms'])->name('terms-sell');

// Cars
Route::get('/cars', [CarController::class, 'index'])->name('cars.index');
Route::get('/cars/{car}', [CarController::class, 'show'])->name('cars.show');

// SEO-friendly car URLs
Route::get('/used-cars', [CarController::class, 'index'])->name('cars.used');
Route::get('/new-cars', [CarController::class, 'index'])->name('cars.new');
Route::get('/car-dealer-egypt', [CarController::class, 'index'])->name('cars.dealer');

// Offers
Route::get('/offers', [OfferController::class, 'index'])->name('offers.index');

// Reviews
Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');

// Blog
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

// Search
Route::get('/search', [SearchController::class, 'search'])->name('search');

// Leads (Buy/Sell Forms)
Route::get('/buy', [LeadController::class, 'showBuyForm'])->name('buy.form');
Route::post('/buy', [LeadController::class, 'storeBuyForm'])->name('buy.store');
Route::get('/sell', [LeadController::class, 'showSellForm'])->name('sell.form');
Route::post('/sell', [LeadController::class, 'storeSellForm'])->name('sell.store');

// Installment Calculator
// Route::get('/installment-calculator', [InstallmentController::class, 'index'])->name('installment.calculator');
// Route::post('/installment-calculator', [InstallmentController::class, 'calculate'])->name('installment.calculate');

// SEO Routes
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap.index');
Route::get('/sitemap-static.xml', [SitemapController::class, 'static'])->name('sitemap.static');
Route::get('/sitemap-cars.xml', [SitemapController::class, 'cars'])->name('sitemap.cars');
Route::get('/sitemap-brands.xml', [SitemapController::class, 'brands'])->name('sitemap.brands');
Route::get('/sitemap-offers.xml', [SitemapController::class, 'offers'])->name('sitemap.offers');

// Auth Routes
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

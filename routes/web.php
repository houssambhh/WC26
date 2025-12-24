<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MatchController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\FanIdController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\CheckoutController;

// Page d'accueil
Route::get('/', [HomeController::class, 'index'])->name('home');

// Final Phases Routes
Route::get('/quarter-finals', function(HomeController $controller) {
    return $controller->showPhase('quarter-finals');
})->name('phases.quarter-finals');

Route::get('/semi-finals', function(HomeController $controller) {
    return $controller->showPhase('semi-finals');
})->name('phases.semi-finals');

Route::get('/final', function(HomeController $controller) {
    return $controller->showPhase('final');
})->name('phases.final');

// Liste des matchs
Route::get('/matches', [MatchController::class, 'index'])->name('matches.index');

// Détails d'un match (pour le moment statique)
Route::get('/match-details', [MatchController::class, 'show'])->name('matches.show');

// Panier
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/tickets/purchase', [CartController::class, 'purchase'])->name('tickets.purchase');

// Checkout (multi-step buy flow)
Route::get('/checkout/start', [CheckoutController::class, 'start'])->name('checkout.start');
Route::get('/checkout/category', [CheckoutController::class, 'category'])->name('checkout.category');
Route::post('/checkout/category', [CheckoutController::class, 'storeCategory'])->name('checkout.category.store');
Route::get('/checkout/personal', [CheckoutController::class, 'personal'])->name('checkout.personal');
Route::post('/checkout/personal', [CheckoutController::class, 'storePersonal'])->name('checkout.personal.store');
Route::get('/checkout/payment', [CheckoutController::class, 'payment'])->name('checkout.payment');
Route::post('/checkout/payment', [CheckoutController::class, 'storePayment'])->name('checkout.payment.store');
Route::post('/checkout/confirm', [CheckoutController::class, 'confirm'])->name('checkout.confirm');

// Fan ID
Route::get('/fan-id', [FanIdController::class, 'index'])->name('fanid.index');

// Country Pages
Route::get('/countries/usa', function(CountryController $controller) {
    return $controller->show('usa');
})->name('countries.usa');

Route::get('/countries/canada', function(CountryController $controller) {
    return $controller->show('canada');
})->name('countries.canada');

Route::get('/countries/mexico', function(CountryController $controller) {
    return $controller->show('mexico');
})->name('countries.mexico');



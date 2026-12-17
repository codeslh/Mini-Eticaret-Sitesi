<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\SiteLogInOutController;
use App\Http\Controllers\SiteRegisterController;
use App\Http\Controllers\SepetController;
use App\Http\Controllers\OrderAndReturnController;
use App\Http\Controllers\AccountController;


Route::get('/', [SiteController::class, 'getSiteData'])->name('home');
Route::get('/product/{slug}/{product_secret_id}', [SiteController::class, 'showProdDetail'])->name('product');
Route::get('/product/category/{slug}/{category_secret_id}', [SiteController::class, 'showProdCategory'])->name('product.category');

Route::view('/register', 'marketshop.pages.register')->name('register');
Route::post('/registered', [SiteRegisterController::class, 'getRegisterUser'])->name('registered');

Route::middleware(['auth.site'])->group(function () {
    Route::get('/cart', [SepetController::class, 'getDataSepet'])->name('cart');
    Route::post('/cart/add', [SepetController::class, 'addSepet'])->name('cart.add');
    Route::post('/cart/remove', [SepetController::class, 'deleteSepet'])->name('cart.remove');
    Route::post('/cart/raise', [SepetController::class, 'raiseProd'])->name('cart.raise');
    Route::post('/cart/removeall', [SepetController::class, 'deleteAll'])->name('cart.remove.all');
    Route::post('/logout', [SiteLogInOutController::class, 'getLogout'])->name('logout.user');
    Route::get('/orders', [OrderAndReturnController::class, 'getDataOrder'])->name('orders');
    Route::get('/order-detail/{order_secret_id}', [OrderAndReturnController::class, 'getDataOrderDetail'])->name('order-detail');
    Route::get('/returns/all', [OrderAndReturnController::class, 'getAllReturn'])->name('returns.all');
    Route::get('/returns/{order_secret_id}', [OrderAndReturnController::class,'goReturnSite'])->name('returns');
    Route::post('/returns/new', [OrderAndReturnController::class, 'postReturn'])->name('returns.new');
    Route::get('/checkout', [OrderAndReturnController::class, 'getDataCheckout'])->name('checkout');
    Route::post('/checkouted', [OrderAndReturnController::class, 'postDataCheckout'])->name('checkouted');
    Route::get('/account', [AccountController::class, 'getAccount'])->name('account');
    Route::post('/account/user/change', [AccountController::class, 'userProfileUpdate'])->name('account.user.update');
    Route::post('/account/user/change/password', [AccountController::class, 'passwordUpdate'])->name('account.user.change.password');
    Route::post('/account/delete', [AccountController::class, 'deleteAccount'])->name('account.delete');
});


Route::view('/login', 'marketshop.pages.login')->name('login.user');
Route::post('/logged', [SiteLogInOutController::class, 'getLogin'])->name('logged.user');

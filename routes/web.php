<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Auth\VerificationController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\OfferController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RequirementController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

// Authentication Routes (Laravel 11 compatible - Auth::routes() removed)
Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login']);
Route::post('logout', [LoginController::class, 'logout'])->name('logout');

// Registration Routes
Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('register', [RegisterController::class, 'register']);

// Password Reset Routes
Route::get('password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('password/reset', [ResetPasswordController::class, 'reset'])->name('password.update');

// Email Verification Routes
Route::get('email/verify', [VerificationController::class, 'show'])->name('verification.notice');
Route::get('email/verify/{id}/{hash}', [VerificationController::class, 'verify'])->name('verification.verify');
Route::post('email/verification-notification', [VerificationController::class, 'resend'])->name('verification.send');

Route::get('/notAdmin', function () {
    return view('helpers.NotAdmin');
});

Route::get('/home', function () {
    return redirect()->route('shop');
});
Route::get('/clear-cache', function () {
    Artisan::call('cache:clear');
    return "Cache is cleared";
})->middleware(['auth', 'isAdmin']);
Route::get('/session-flush', function () {
    \session()->flush();
    return "Session is cleared";
})->middleware(['auth', 'isAdmin']);

// Shop
Route::get('/', [ShopController::class, 'index'])->name('shop');
Route::post('shop/filters', [ShopController::class, 'filters'])->name('shop.filters');
Route::get('shop/filters', [ShopController::class, 'filters'])->name('shop.filters');
Route::get('shop/search', [ShopController::class, 'search'])->name('shop.search');
Route::post('shopping-cart', [ShopController::class, 'shopping_cart'])->name('shopping-cart');
Route::get('shopping-cart', [ShopController::class, 'shopping_cart'])->name('shopping-cart');
Route::get('contact', [ShopController::class, 'contact'])->name('contact');
Route::get('control-panel', [ShopController::class, 'control_panel'])->name('control-panel');
Route::post('contact-email', [ShopController::class, 'contactemail'])->name('contact-email')->middleware('throttle:5,60');
Route::get('large-map', [ShopController::class, 'show_large_map'])->name('large-map');

// Users
Route::get('users/index', [UserController::class, 'index'])->name('users.index');
Route::post('users/get-user-role', [UserController::class, 'get_user_role'])->name('users.get-user-role');
Route::post('users/update-role', [UserController::class, 'update_role'])->name('users.update-role');

// Books
Route::get('books/sample', [BookController::class, 'sample'])->name('books.sample');
Route::post('books/drag-and-drop-upload', [BookController::class, 'drag_and_drop_upload'])->name('books.drag-and-drop-upload');
Route::resource('books', BookController::class);
Route::post('books/rate', [BookController::class, 'rate'])->name('books.rate');

// Categories
Route::post('categories/get-category', [CategoryController::class, 'get_category'])->name('categories.get-category');
Route::post('categories/remove-book', [CategoryController::class, 'remove_book'])->name('categories.remove-book');
Route::resource('categories', CategoryController::class);

// Comments
Route::resource('comments', CommentController::class);
Route::post('comments/rate', [CommentController::class, 'rate'])->name('comments.rate');

// Offers
Route::post('offers/get-offer', [OfferController::class, 'get_offer'])->name('offers.get-offer');
Route::resource('offers', OfferController::class);

// Profiles
Route::resource('profiles', ProfileController::class);
Route::post('profiles/add-to-wishlist', [ProfileController::class, 'add_to_wishlist'])->name('profiles.add-to-wishlist');

// Invoices
Route::resource('invoices', InvoiceController::class);
Route::post('invoices/exportPDF', [InvoiceController::class, 'exportPDF'])->name('exportPDF');

// Requirements
Route::resource('requirements', RequirementController::class);
Route::post('requirements/get-requirement', [RequirementController::class, 'get_requirement'])->name('requirements.get-requirement');

// Stocks
Route::resource('stocks', StockController::class);
Route::post('stocks/get-stock', [StockController::class, 'get_stock'])->name('stocks.get-stock');
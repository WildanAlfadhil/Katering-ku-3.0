<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminOrderController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');

Route::get('/syarat-dan-ketentuan', function () {
    return Inertia::render('Terms');
})->name('terms');

Route::get('/kebijakan-privasi', function () {
    return Inertia::render('Privacy');
})->name('privacy');

Route::get('/pengaturan-cookie', function () {
    return Inertia::render('Cookies');
})->name('cookies');

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminMenuController;
use App\Http\Controllers\AdminTestimonialController;

use App\Http\Controllers\CustomerDashboardController;
use App\Http\Controllers\CustomerOrderController;

Route::middleware(['auth', 'verified', 'admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin/orders', [AdminOrderController::class, 'index'])->name('admin.orders');
    Route::patch('/admin/orders/{order}', [AdminOrderController::class, 'update'])->name('admin.orders.update');
    
    // Menus CRUD
    Route::get('/admin/menus', [AdminMenuController::class, 'index'])->name('admin.menus');
    Route::get('/admin/menus/create', [AdminMenuController::class, 'create'])->name('admin.menus.create');
    Route::post('/admin/menus', [AdminMenuController::class, 'store'])->name('admin.menus.store');
    Route::patch('/admin/menus/{menu}', [AdminMenuController::class, 'update'])->name('admin.menus.update');
    Route::delete('/admin/menus/{menu}', [AdminMenuController::class, 'destroy'])->name('admin.menus.destroy');

    // Testimonials CRUD
    Route::get('/admin/testimonials', [AdminTestimonialController::class, 'index'])->name('admin.testimonials');
    Route::post('/admin/testimonials', [AdminTestimonialController::class, 'store'])->name('admin.testimonials.store');
    Route::patch('/admin/testimonials/{testimonial}', [AdminTestimonialController::class, 'update'])->name('admin.testimonials.update');
    Route::delete('/admin/testimonials/{testimonial}', [AdminTestimonialController::class, 'destroy'])->name('admin.testimonials.destroy');
});

Route::middleware(['auth', 'verified', 'customer'])->group(function () {
    Route::get('/pelanggan/dashboard', [CustomerDashboardController::class, 'dashboard'])->name('customer.dashboard');
    Route::get('/pelanggan/menu', [CustomerDashboardController::class, 'menu'])->name('customer.menu');
    Route::get('/pelanggan/keranjang', [CustomerDashboardController::class, 'cart'])->name('customer.cart');
    Route::get('/pelanggan/pesanan', [CustomerOrderController::class, 'index'])->name('customer.orders');
    Route::post('/pelanggan/pesanan', [CustomerOrderController::class, 'store'])->name('customer.orders.store');
});

Route::get('/dashboard', function () {
    $user = auth()->user();
    if ($user && $user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('customer.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

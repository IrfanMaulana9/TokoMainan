<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MainanController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PaymentStatusController;
use App\Http\Controllers\WebhookController;

Route::get('/', [MainanController::class, 'index'])->name('home');

Route::get('/produk', [MainanController::class, 'catalog'])->name('products.catalog');
Route::get('/produk/{id}', [MainanController::class, 'show'])->name('products.show');
Route::get('/tentang', function () {
    return view('public.about');
})->name('about');
Route::get('/kontak', function () {
    return view('public.contact');
})->name('contact');

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', function () {

        if (Auth::user()->role == 'admin') {
            return redirect()->route('admin.mainans.index');
        }
        return view('dashboard');
    })->name('dashboard');


    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{mainan}', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/cart/{cart}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{cart}', [CartController::class, 'remove'])->name('cart.remove');
    Route::delete('/cart', [CartController::class, 'clear'])->name('cart.clear');

    Route::get('/checkout', [TransactionController::class, 'checkoutCart'])->name('checkout.cart');
    Route::post('/checkout', [TransactionController::class, 'storeCart'])->name('checkout.store');

    Route::post('/payment/create-intent', [PaymentController::class, 'createPaymentIntent'])->name('payment.create-intent');
    Route::post('/payment/confirm', [PaymentController::class, 'confirmPayment'])->name('payment.confirm');
    Route::get('/payment/success/{transaction}', [PaymentController::class, 'success'])->name('payment.success');

    Route::get('/payment/status/{transaction}', [PaymentStatusController::class, 'getStatus'])->name('payment.status');
    Route::get('/transactions', [PaymentStatusController::class, 'getUserTransactions'])->name('transactions.list');
    Route::post('/payment/verify/{transaction}', [PaymentStatusController::class, 'verifyPaymentManually'])->name('payment.verify');

    // Keep old routes for direct purchase
    Route::get('/buy/{mainan}', [TransactionController::class, 'show'])->name('buy.show');
    Route::post('/buy', [TransactionController::class, 'store'])->name('buy.store');
});


Route::middleware(['auth', 'admin'])->group(function () {

    Route::get('/admin/transactions', [TransactionController::class, 'indexAdmin'])->name('admin.transactions.index');
    Route::patch('/admin/transactions/{id}/confirm', [TransactionController::class, 'confirmTransaction'])->name('admin.transactions.confirm');


    Route::resource('/admin/mainans', MainanController::class)->names('admin.mainans');
});


Route::post('/webhook/stripe', [WebhookController::class, 'handleStripeWebhook'])->name('webhook.stripe');

require __DIR__.'/auth.php';

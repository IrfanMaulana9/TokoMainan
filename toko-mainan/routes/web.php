<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MainanController;
use App\Http\Controllers\TransactionController;

Route::get('/', [MainanController::class, 'index'])->name('home');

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

    Route::get('/buy/{mainan}', [TransactionController::class, 'show'])->name('buy.show');
    Route::post('/buy', [TransactionController::class, 'store'])->name('buy.store');
});


Route::middleware(['auth', 'admin'])->group(function () {
    
    Route::get('/admin/transactions', [TransactionController::class, 'indexAdmin'])->name('admin.transactions');
    

    Route::resource('/admin/mainans', MainanController::class)->names('admin.mainans');
});


require __DIR__.'/auth.php';

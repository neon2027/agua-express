<?php

use App\Models\Branch;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $branches = Branch::where('is_active', true)->orderBy('name')->get();

    return view('welcome', compact('branches'));
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
    Route::livewire('orders/new', 'pages::place-order')->name('orders.create');
    Route::livewire('orders', 'pages::my-orders')->name('orders.index');
});

require __DIR__.'/settings.php';

<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\Admin\BrandController;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::get('/', action: function () {
    return view('welcome');
})->name('home');

Route::get('/hel', action: function () {
    return view('hello', ['name'=>"World and me"]);
})->name('hello');


Route::get('/hello', function(){
    return "<h1>Hello Laravel</h1>";
});
Route::get('/contact', function(){
    return "<h1>Hello Contact</h1>";
});

Route::get('/about', [AboutController::class, 'index']);

Route::get('/admin/brands', [BrandController::class, 'index']);

Route::get('/admin/brands/create', [BrandController::class, 'create']);

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});

require __DIR__.'/auth.php';

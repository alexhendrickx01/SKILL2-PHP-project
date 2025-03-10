<?php

use App\Livewire\Registration;
use Illuminate\Support\Facades\Route;

route::view('/', 'home') -> name('home');
Route::get('/registration', Registration::class)->name('registration');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified'
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});


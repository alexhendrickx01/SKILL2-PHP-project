<?php

use Illuminate\Support\Facades\Route;

route::view('/', 'home') -> name('home');
Route::view('/registration', 'livewire.registration') -> name('Registration');
Route::view('/registrations', 'livewire.admin.registrations') -> name('Registrations');
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified'
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});


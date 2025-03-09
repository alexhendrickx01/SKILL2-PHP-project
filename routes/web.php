<?php

use App\Livewire\Admin\Users;
use Illuminate\Support\Facades\Route;

route::view('/', 'home') -> name('home');
Route::view('/registration', 'livewire.registration') -> name('Registration');
Route::view('/registrations', 'livewire.admin.registrations') -> name('Registrations');


//Route::view('/users','livewire.admin.users') -> name('Users');
Route::get('/users',Users::class) -> name('users');


Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified'
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});


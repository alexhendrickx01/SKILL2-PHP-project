<?php

use App\Livewire\TrainingAanwezigheid;
use Illuminate\Support\Facades\Route;

route::view('/', 'home') -> name('home');

Route::view('trainingen', 'training')->name('training');


Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified'
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});

Route::get('nav', function () {
    return view('components.layout.nav');
});

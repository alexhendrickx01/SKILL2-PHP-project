<?php

use App\Livewire\TrainingsAttendance;
use App\Livewire\GamesAttendance;
use Illuminate\Support\Facades\Route;

route::view('/', 'home') -> name('home');
Route::view('/registration', 'livewire.registration') -> name('Registration');
Route::view('/registrations', 'livewire.admin.registrations') -> name('Registrations');
Route::get('trainings', TrainingsAttendance::class)->name('trainings');
Route::get('matches', GamesAttendance::class)->name('matches');


Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified'
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});


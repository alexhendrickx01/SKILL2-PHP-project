<?php

use App\Livewire\Admin\TrainingAttendance;
use App\Livewire\Admin\Users;
use App\Livewire\Registration;
use App\Livewire\Admin\Registrations;
use App\Livewire\TrainingAanwezigheid;
use Illuminate\Support\Facades\Route;

route::view('/', 'home') -> name('home');
Route::get('/registration', Registration::class)->name('registration');
Route::get('users', Users::class)->name('users');

Route::get('training', TrainingAanwezigheid::class)->name('trainingen');
Route::get('training-attendance', TrainingAttendance::class)->name('training-attendance');
Route::prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('registrations', Registrations::class)->name('registrations');
    });

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified'
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});



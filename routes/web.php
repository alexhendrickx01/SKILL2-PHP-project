<?php

use App\Livewire\Admin\GroupPurchase;
use App\Livewire\Admin\TrainingAttendance;
use App\Livewire\Approval;
use App\Livewire\Admin\Users;
use App\Livewire\MaterialPurchase;
use App\Livewire\Registration;
use App\Livewire\Admin\Registrations;
use App\Livewire\TrainingsAttendance;
use App\Livewire\GamesAttendance;
use Illuminate\Support\Facades\Route;

route::view('/', 'home') -> name('home');
Route::get('/registration', Registration::class)->name('registration');



Route::get('/approval', Approval::class)->name('approval');
Route::get('trainings', TrainingsAttendance::class)->name('trainings');
Route::get('matches', GamesAttendance::class)->name('matches');
Route::get('groepsaankoop', MaterialPurchase::class)->name('groepsaankoop');

Route::prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('registrations', Registrations::class)->name('registrations');
        Route::get('users', Users::class)->name('users');
        Route::get('training-attendance', TrainingAttendance::class)->name('training-attendance');
        Route::get('groepsaankoop', GroupPurchase::class)->name('groepsaankoop');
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



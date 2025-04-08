<?php

use App\Livewire\Admin\Mail;
use App\Livewire\Admin\TrainingAttendance;
use App\Livewire\Admin\TrainingBooking;
use App\Livewire\Approval;
use App\Livewire\Admin\Users;
use App\Livewire\Registration;
use App\Livewire\Admin\Registrations;
use App\Livewire\Selections;
use App\Livewire\TeamArrangement;
use App\Livewire\TrainingsAttendance;
use App\Livewire\GamesAttendance;
use Illuminate\Support\Facades\Route;

route::view('/', 'home') -> name('home');
Route::get('/registration', Registration::class)->name('registration');



Route::get('trainings', TrainingsAttendance::class)->name('trainings');
Route::get('matches', GamesAttendance::class)->name('matches');


// Team Generation Routes
Route::get('selectie', Selections::class)->name('selectie');
Route::get('/selectie/ploeg-opstelling/{date}', TeamArrangement::class)->name('selectie.ploeg-opstelling');


Route::prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('registrations', Registrations::class)->name('registrations');
        Route::get('users', Users::class)->name('users');
        Route::get('training-attendance', TrainingAttendance::class)->name('training-attendance');
        Route::get('approval', Approval::class)->name('approval');
        Route::get('mails', Mail::class)->name('mails');
        Route::get('training-inplannen', TrainingBooking::class)->name('training-inplannen');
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



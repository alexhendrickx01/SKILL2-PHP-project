<?php
// Alex Hendrickx

use App\Livewire\Admin\GroupPurchase;
use App\Livewire\Admin\Seizoenen;
use App\Livewire\Admin\TrainingAttendance;
use App\Http\Middleware\ActiveUser;
use App\Http\Middleware\BoardMember;
use App\Http\Middleware\InterclubLeader;
use App\Http\Middleware\Member;
use App\Http\Middleware\President;
use App\Http\Middleware\Trainer;
use App\Livewire\Admin\Mail;
use App\Livewire\Admin\TrainingBooking;
use App\Livewire\Approval;
use App\Livewire\Admin\Users;
use App\Livewire\MaterialPurchase;
use App\Livewire\Registration;
use App\Livewire\Admin\Registrations;
use App\Livewire\Selections;
use App\Livewire\TeamArrangement;
use App\Livewire\TrainingsAttendance;
use App\Livewire\GamesAttendance;
use Illuminate\Support\Facades\Route;

route::view('/', 'home') -> name('home');

// Pagina's voor de leden
Route::middleware(['auth', Member::class, ActiveUser::class])->group(function () {
    Route::get('/registration', Registration::class)->name('registration');
    Route::get('trainings', TrainingsAttendance::class)->name('trainings');
    Route::get('matches', GamesAttendance::class)->name('matches');
    Route::get('groepsaankoop', MaterialPurchase::class)->name('groepsaankoop');
});

// Admin pagina's voor de trainer
Route::middleware(['auth', Trainer::class, ActiveUser::class])->prefix('trainer')->name('trainer.')->group(function () {
    Route::get('training-inplannen', TrainingBooking::class)->name('training-inplannen');
    // Team Generation Routes
    Route::get('selectie', Selections::class)->name('selectie');
    Route::get('/selectie/ploeg-opstelling/{date}', TeamArrangement::class)->name('selectie.ploeg-opstelling');
});

// Admin pagina's voor de interclubleider
Route::middleware(['auth', InterclubLeader::class, ActiveUser::class])->prefix('admin')->name('admin.')->group(function () {
});

Route::prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('registrations', Registrations::class)->name('registrations');
        Route::get('users', Users::class)->name('users');
        Route::get('training-attendance', TrainingAttendance::class)->name('training-attendance');
        Route::get('groepsaankoop', GroupPurchase::class)->name('groepsaankoop');
        Route::get('seizoenen', Seizoenen::class)->name('seizoenen');
    });

// Admin pagina's voor de bestuursleden
Route::middleware(['auth', BoardMember::class, ActiveUser::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('registrations', Registrations::class)->name('registrations');
});

// Admin pagina's voor de voorzitter
Route::middleware(['auth', President::class, ActiveUser::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('users', Users::class)->name('users');
    Route::get('approval', Approval::class)->name('approval');
    Route::get('mails', Mail::class)->name('mails');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
    ActiveUser::class,
])->group(function () {
    Route::get('/dashboard', function () {
        return view('home');
    })->name('home');
});
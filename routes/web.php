<?php
// Alex Hendrickx - r0892196

use App\Livewire\Admin\Opponents;
use App\Livewire\Admin\Seasons;
use App\Livewire\Admin\GroupPurchase;
use App\Http\Middleware\ProspectiveMember;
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
use App\Livewire\Livescore;
use App\Livewire\MaterialPurchase;
use App\Livewire\Registration;
use App\Livewire\Admin\Registrations;
use App\Livewire\Selections;
use App\Livewire\TeamArrangement;
use App\Livewire\TrainingsAttendance;
use App\Livewire\GamesAttendance;
use Illuminate\Support\Facades\Route;

route::view('/', 'home') -> name('home');

// Pagina's voor kandidaat-leden
Route::middleware(['auth', ProspectiveMember::class, ActiveUser::class])->group(function () {
    Route::get('registration', Registration::class)->name('registration');
});

// Pagina's voor de leden
Route::middleware(['auth', Member::class, ActiveUser::class])->group(function () {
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
    Route::get('livescore', Livescore::class)->name('livescore');
    Route::get('tegenstander', Opponents::class)->name('tegenstander');
});


// Admin pagina's voor de bestuursleden
Route::middleware(['auth', BoardMember::class, ActiveUser::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('approval', Approval::class)->name('approval');
    Route::get('groepsaankoop', GroupPurchase::class)->name('groepsaankoop');
});

// Admin pagina's voor de voorzitter
Route::middleware(['auth', President::class, ActiveUser::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('users', Users::class)->name('users');
    Route::get('mails', Mail::class)->name('mails');
    Route::get('registrations', Registrations::class)->name('registrations');
    Route::get('seasons', Seasons::class)->name('seasons');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
    ActiveUser::class,
])->group(function () {
    Route::get('/dashboard', function () {
        return view('home');
    });
});

<?php
//Asan Yousoupov r0915550
namespace App\Livewire\Forms;

use App\Livewire\Registration;
use App\Models\SeasonRegistration;
use App\Models\User;
use Livewire\Attributes\Validate;
use Livewire\Form;

class RegistrationForm extends Form
{
    public $id = null;
    #[Validate('required|email|exists:users,email', as: 'email')]
    public $user_email = null;
    #[Validate('required|exists:seasons,id', as: 'season')]
    public $season_id = null;
    #[Validate('required|exists:season_types,id', as: 'season type')]
    public $season_type_id = null;
    #[Validate(as: 'payment date')]
    public $payment_date = null;
    #[Validate('required', as: 'registration date')]
    public $registration_date = null;
    #[Validate(as: 'approval date')]
    public $approval_date = null;
    #[Validate('nullable|exists:rankings,id', as: 'ranking')]
    public $ranking_id = null;

    // create a new registration
    public function create()
    {
        $this->validate();
        // Find the user by email
        $user = User::where('email', $this->user_email)->first();
        SeasonRegistration::create([
            'user_id' => $user->id,
            'season_id' => $this->season_id,
            'season_type_id' => $this->season_type_id,
            'payment_date' => $this->payment_date,
            'registration_date' => $this->registration_date,
            'approval_date' => $this->approval_date,
            'ranking_id' => $this->ranking_id,
        ]);
    }

    // update the selected registration
    public function update(SeasonRegistration $registration) {
        $this->validate();
        // Find the user by email
        $user = User::where('email', $this->user_email)->first();
        $registration->update([
            'user_id' => $user->id,
            'season_id' => $this->season_id,
            'season_type_id' => $this->season_type_id,
            'payment_date' => $this->payment_date,
            'registration_date' => $this->registration_date,
            'approval_date' => $this->approval_date,
            'ranking_id' => $this->ranking_id,
        ]);
    }
}

<?php

namespace App\Livewire\Admin;

use App\Livewire\Forms\RegistrationForm;
use App\Models\Ranking;
use App\Models\Season;
use App\Models\SeasonRegistration;
use App\Models\SeasonType;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class Registrations extends Component
{
    use WithPagination;

    // public properties
    public $perPage = 10;
    public $sortColumn = 'id';
    public $sortOrder = 'desc';
    public RegistrationForm $form;

    // CRUD operations
    public function newRegistration()
    {
        $this->form->reset();
        $this->resetErrorBag();
    }

    public function createRegistration()
    {
        $this->form->create();
    }

    public function editRegistration(SeasonRegistration $registration)
    {
        $this->resetErrorBag();

        // Convert model to array
        $registrationData = $registration->toArray();
        // Convert user_id to user_email
        $registrationData['user_email'] = $registration->user->email ?? null;

        $this->form->fill($registrationData);

    }

    public function updateRegistration(SeasonRegistration $registration)
    {
        $this->form->update($registration);
    }

    public function deleteRegistration(SeasonRegistration $registration)
    {
        $registration->delete();
    }

    #[Layout('layouts.ttc-westel-layout')]
    public function render()
    {
        // get the seasons, seasontypes and rankings for the dropdown in the modal
        $seasons = Season::orderBy($this->sortColumn, $this->sortOrder)->get();
        $season_types = SeasonType::orderBy('id')->get();
        $rankings = Ranking::orderBy('id')->get();

        $registrations = SeasonRegistration::query()
            ->orderBy($this->sortColumn, $this->sortOrder)
            ->get();
        return view('livewire.admin.registrations', compact('rankings', 'registrations','seasons','season_types'));
    }
}

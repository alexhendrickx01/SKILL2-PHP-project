<?php

namespace App\Livewire\Admin;

use App\Livewire\Forms\RankingForm;
use App\Livewire\Forms\RegistrationForm;
use App\Models\Ranking;
use App\Models\Season;
use App\Models\SeasonRegistration;
use App\Models\SeasonType;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithPagination;

class Registrations extends Component
{
    // public properties
    public $sortColumn = 'id';
    public $sortOrder = 'desc';
    public RegistrationForm $form;
    public RankingForm $formRanking;
    public $filter = '';

    // CRUD operations registrations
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

    // CRUD operations rankings
    public function newRanking()
    {
        $this->formRanking->reset();
        $this->resetErrorBag();
    }

    public function createRanking()
    {
        $this->formRanking->create();
    }

    public function editRanking(Ranking $ranking)
    {
        $this->resetErrorBag();

        // Convert model to array
        $rankingData = $ranking->toArray();

        $this->formRanking->fill($rankingData);

    }

    public function updateRanking(Ranking $ranking)
    {
        $this->formRanking->update($ranking);
    }

    public function deleteRanking(Ranking $ranking)
    {
        $ranking->delete();
    }

    #[Layout('layouts.ttc-westel-layout')]
    public function render()
    {
        // get the seasons, seasontypes and rankings for the dropdown in the modal
        $seasons = Season::orderBy($this->sortColumn, $this->sortOrder)->get();
        $season_types = SeasonType::orderBy('id')->get();
        $rankings = Ranking::orderBy('name')->get();
        $registrations = SeasonRegistration::query()
            ->join('users', 'users.id', '=', 'season_registrations.user_id')
            ->orderBy($this->sortColumn, $this->sortOrder)
            ->where('users.email', 'like', "%{$this->filter}%")
            ->get();
        return view('livewire.admin.registrations', compact('rankings', 'registrations','seasons','season_types'));
    }
}

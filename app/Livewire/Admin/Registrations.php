<?php
//Asan Yousoupov R0915550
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

#[Layout('layouts.ttc-westel-layout', ['developer' => 'Asan Yousoupov - R0915550','title' => 'Inschrijvingen beheren'])]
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
        // Succesbericht
        session()->flash('message', 'Inschrijving succesvol toegevoegd.');
    }

    public function editRegistration(SeasonRegistration $registration)
    {
        $this->resetErrorBag();
        $registrationData = $registration->toArray();
        $registrationData['user_email'] = $registration->user->email ?? null;
        $this->form->fill($registrationData);
    }

    public function updateRegistration(SeasonRegistration $registration)
    {
        $this->form->update($registration);
        // Succesbericht
        session()->flash('message', 'Inschrijving succesvol aangepast.');
    }

    public function deleteRegistration(SeasonRegistration $registration)
    {
        $registration->delete();
        // Succesbericht
        session()->flash('message', 'Inschrijving succesvol verwijderd.');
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
        session()->flash('message', 'Klassement succesvol toegevoegd.');
    }

    public function editRanking(Ranking $ranking)
    {
        $this->resetErrorBag();
        $rankingData = $ranking->toArray();
        $this->formRanking->fill($rankingData);
    }

    public function updateRanking(Ranking $ranking)
    {
        $this->formRanking->update($ranking);
        // Succesbericht
        session()->flash('message', 'Klassement succesvol aangepast.');
    }

    public function deleteRanking(Ranking $ranking)
    {
        $ranking->delete();
        // Succesbericht
        session()->flash('message', 'Klassement succesvol verwijderd.');
    }

    public function render()
    {
        // get the seasons, seasontypes and rankings for the dropdown in the modal
        $seasons = Season::orderBy($this->sortColumn, $this->sortOrder)->get();
        $season_types = SeasonType::orderBy('id')->get();
        $rankings = Ranking::orderBy('name')->get();
        $registrations = SeasonRegistration::query()
            ->with(['user', 'season', 'season_type', 'ranking']) // eager load all needed
            ->when($this->filter, fn($query) => //filters
            $query->whereHas('user', fn($q) => //filters
            $q->where('email', 'like', "%{$this->filter}%"))) //filters
            ->orderBy($this->sortColumn, $this->sortOrder) //filters
            ->get(); //filters
        return view('livewire.admin.registrations', compact('rankings', 'registrations','seasons','season_types'));
    }
}

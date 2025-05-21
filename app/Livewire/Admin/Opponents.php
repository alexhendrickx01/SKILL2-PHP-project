<?php
// Alex Hendrickx - r0892196

namespace App\Livewire\Admin;

use App\Livewire\Forms\PlayWeekTeamForm;
use App\Models\GameAttendance;
use App\Models\Opponent;
use App\Models\PlayWeek;
use App\Models\PlayWeekTeam;
use App\Models\Season;
use App\Models\Team;
use App\Traits\SweetAlertTrait;
use Carbon\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Component;

class Opponents extends Component
{
    use SweetAlertTrait;

    public $search;
    public $showModal = false;

    public PlayWeekTeamForm $form;

    public function resetValues(): void
    {

        $this->form->fill([
            'id' => null,
            'team_id' => null,
            'training_type_id' => null,
            'user_id' => null,
            'startTime' => null,
            'endTime' => null,
            'date' => null,
        ]);

        $this->resetErrorBag();
    }




    public function newOpponent()
    {
        $this->form->reset();
        $this->resetErrorBag();
        $this->form->play_day = now()->format('Y-m-d');
        $this->form->play_hour = now()->format('H:i');
        $this->form->home = false;

        $this->showModal = true;
    }

    public function createOpponent()
    {
        $success = $this->form->create();

        if (!$success) {
            $this->swalToast("Geen geldige speeldag gevonden voor deze datum.", 'error', [
                'icon' => 'error'
            ]);
            return; // niets toevoegen, modal blijft open
        }

        $this->showModal = false;
        $this->swalToast("The record <b><i>{$this->form->opponent_id}</i></b> has been added", 'success', [
            'icon' => 'success'
        ]);
    }





    public function editPlayWeekTeam(PlayWeekTeam $playWeekTeam): void
    {
        $this->resetErrorBag();
        $this->form->fill($playWeekTeam);

        $this->showModal = true;
    }
    public function updatePlayWeekTeam(PlayWeekTeam $playWeekTeam): void
    {
        $this->form->update($playWeekTeam);
        $this->showModal = false;
        $tegenstanderNaam = Opponent::find($this->form->opponent_id)?->name;

        $this->swalToast("De tegenstander <b><i>{$tegenstanderNaam}</i></b>  is aangepast",
            'info', [
                'icon' => 'success'
            ]);
    }







    public function deleteOpponent(int $id)
    {
        $brand = PlayWeekTeam::findOrFail($id);

        // Format datum zoals je dat normaal in Blade doet
        $formattedDate = Carbon::parse($brand->play_day)->format('d/m/Y');

        $this->swalConfirm(
            "Ben je zeker dat je de tegenstander wilt verwijderen?",
            "<b>Tegenstander:</b> <i>{$brand->opponent->name}</i> <br/> <b>Dag:</b> <i>{$formattedDate}</i> <br/> <b>Uur:</b> <i>{$brand->play_hour}</i>",
            'info',
            'delete-brand',
            $brand->id
        );
    }

    // the Opponent has been fully deleted
    // this method is called by the swalConfirm event
    #[On('delete-brand')]
    public function deleteConfirmed(int $id)
    {
        $playWeekTeam = PlayWeekTeam::findOrFail($id);

        $playWeekTeam->delete();

        $this->swalToast("The opponent <b><i>{$playWeekTeam->team->name}</i></b> has been deleted", 'info', [
            'icon' => 'info'
        ]);
    }





    #[Layout('layouts.ttc-westel-layout')]

    public function render()
    {
        // Haal de opponents op
        $opponents = PlayWeekTeam::orderBy('play_day', 'desc')
            ->whereHas('opponent', function ($query) {
                $query->where('name', 'like', "%{$this->search}%");
            })
            ->get();

        $uniqueOpponents = $opponents
            ->unique(fn($item) => $item->opponent_id)
            ->sortBy(fn($item) => $item->opponent->name)
            ->values(); // reset de keys voor nette iteratie in Blade

        $uniqueTeams = $opponents
            ->unique(fn($item) => $item->team_id)
            ->sortBy(fn($item) => $item->team->name)
            ->values(); // reset de keys voor nette iteratie in Blade



        // Voeg attendances toe aan elke opponent



        // Pass de opponents met attendances naar de view
        return view('livewire.admin.opponents', compact('opponents', 'uniqueOpponents', 'uniqueTeams'));

    }
}

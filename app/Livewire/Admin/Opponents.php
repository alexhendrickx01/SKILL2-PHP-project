<?php
// Alex Hendrickx - r0892196

namespace App\Livewire\Admin;

use App\Livewire\Forms\PlayWeekTeamForm;
use App\Models\GameAttendance;
use App\Models\Opponent;
use App\Models\PlayWeek;
use App\Models\PlayWeekTeam;
use App\Models\Season;
use App\Traits\SweetAlertTrait;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.ttc-westel-layout', ['developer' => 'Alex Hendrickx - R0892196','title' => 'Tegenstanders beheren'])]
class Opponents extends Component
{
    use SweetAlertTrait;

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

    public function editPlayWeekTeam(PlayWeekTeam $playWeekTeam): void
    {
        $this->resetErrorBag();
        $playWeekTeam->fill([
            'id' => $playWeekTeam->id,
            'team_id' => $playWeekTeam->team_id,
            'play_hour' => $playWeekTeam->play_hour,
            'play_day' => $playWeekTeam->play_day,
        ]);
        $this->showModal = true;
    }
    public function updateUser(PlayWeekTeam $playWeekTeam): void
    {
        $this->form->update($playWeekTeam);
        $this->showModal = false;
        $this->swalToast("The playweek team <b><i>{$this->form->first_name}</i></b>  has been updated",
            'info', [
                'icon' => 'success'
            ]);
    }

    public function deleteOpponent(PlayWeekTeam $playWeekTeam)
    {
        $playWeekTeam->delete();
        $this->swalToast("The opponent <b><i>{$playWeekTeam->name}</i></b> has been deleted",
            'info', [
                'icon' => 'info'
            ]);
    }

    #[Layout('layouts.ttc-westel-layout')]

    public function render()
    {
// Haal de opponents op
        $opponents = PlayWeekTeam::orderBy('team_id')->get();

        // Voeg attendances toe aan elke opponent



        // Pass de opponents met attendances naar de view
        return view('livewire.admin.opponents', compact('opponents'));

    }
}

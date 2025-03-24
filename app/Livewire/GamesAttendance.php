<?php

namespace App\Livewire;

use App\Models\GameAttendance;
use App\Models\PlayWeekTeam;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;

class GamesAttendance extends Component
{
    #[Validate('required | max:200')]
    public $remarks = [];

    public function mount()
    {
        if (!auth()->check()) {
            abort(403, 'Je moet ingelogd zijn om deze pagina te bekijken.');
        }

        $this->loadRemarks();
    }

    public function toggleAttendance($teamId, $userId, $playweekId)
    {
        $attendance = GamesAttendance::where([
            'team_id' => $teamId,
            'play_week_id' => $playweekId,
            'user_id' => $userId,
        ])->first();

        if (!$attendance) {
            GamesAttendance::create([
                'team_id' => $teamId,
                'play_week_id' => $playweekId,
                'user_id' => $userId,
                'remark' => null,
            ]);
        } else {
            $attendance->delete();
        }

        $this->loadRemarks(); // Reload remarks after toggling attendance
    }

    public function loadRemarks()
    {
        $this->remarks = [];
    }

    public function saveRemark($teamId, $playweekId)
    {

        $this->validate([
            "remarks.{$teamId}_{$playweekId}" => 'max:200',
        ]);
        $this->remarks = array_map('trim', $this->remarks);

        $key = "{$teamId}_{$playweekId}";

        GameAttendance::where([
            'team_id' => $teamId,
            'play_week_id' => $playweekId,
            'user_id' => auth()->id(),
        ])->update(['remark' => $this->remarks[$key] ?? '']);

        $this->resetValues();
    }

    public function resetValues()
    {
        $this->reset(['remarks']);
        $this->resetErrorBag();
    }

    #[Layout('layouts.ttc-westel-layout', ['title' => 'Overzicht aanwezigheid wedstrijden'])]
    public function render()
    {
        $playweekTeams = PlayWeekTeam::with('team', 'playweek', 'gameAttendance', 'opponent')->get();
        $attendances = GameAttendance::with('user')->get();

        return view('livewire.games-attendance', compact('playweekTeams', 'attendances'));
    }
}

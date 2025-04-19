<?php

namespace App\Livewire;

use App\Models\Game;
use App\Models\GameAttendance;
use App\Models\PlayWeekTeam;
use App\Models\TrainingAttendance;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;

class GamesAttendance extends Component
{
    #[Validate('required | max:200')]
    public string $remark;

    public function toggleAttendance($teamId, $userId, $playweekId)
    {
        $attendance = GameAttendance::query()
            ->where('team_id', $teamId)
            ->where('user_id', $userId)
            ->where('play_week_id', $playweekId)
            ->value('attendance');

        //Dit moet nog verandert worden
        if ($attendance == null) {
            GameAttendance::firstOrCreate(
                [
                    'team_id' => $teamId,
                    'user_id' => $userId,
                    'play_week_id' => $playweekId,
                ],
                ['attendance' => 1]
            );
        }
        if ($attendance == 1) {
            DB::table('game_attendances')
                ->where('team_id', $teamId)
                ->where('user_id', $userId)
                ->where('play_week_id', $playweekId)
                ->update(['attendance' => 0,
                    'remark' => null]);
        }
        elseif ($attendance == 0) {
            DB::table('game_attendances')
                ->where('team_id', $teamId)
                ->where('user_id', $userId)
                ->where('play_week_id', $playweekId)
                ->update(['attendance' => 1]);
        }

    }

    public function saveRemark($teamId, $playweekId)
    {

        $this->validate();

        DB::table('game_attendances')
            ->where('team_id', $teamId)
            ->where('play_week_id', $playweekId)
            ->where('user_id', auth()->id())
            ->update(['remark' => $this->remark]);

        $this->resetValues();
    }

    public function getUserRemark($playweekTeam, $attendance)
    {
        return $playweekTeam->play_week_id == $attendance->play_week_id
            && $playweekTeam->team_id == $attendance->team_id
            && auth()->id() === $attendance->user_id
            && $attendance->remark;
    }

    public function resetValues()
    {
        $this->reset(['remark']);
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

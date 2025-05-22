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

#[Layout('layouts.ttc-westel-layout', ['developer' => 'Ömer Ünlü - R0983508','title' => 'Aanwezigheid wedstrijden'])]
class GamesAttendance extends Component
{
    public $remark = [];

    public function toggleAttendance($teamId, $userId, $playWeekId)
    {
        $attendance = GameAttendance::query()
            ->where('team_id', $teamId)
            ->where('user_id', $userId)
            ->where('play_week_id', $playWeekId)
            ->get();

        if ($attendance->isEmpty()) {
            DB::table('game_attendances')->insert([
                'team_id' => $teamId,
                'user_id' => $userId,
                'play_week_id' => $playWeekId,
                'remark' => null,
            ]);
        } else {
            DB::table('game_attendances')
                ->where('team_id', $teamId)
                ->where('user_id', $userId)
                ->where('play_week_id', $playWeekId)
                ->delete();
        }
    }

    public function saveRemark($teamId, $playWeekId)
    {
        $key = "{$teamId}_{$playWeekId}";
        $this->validate([
            "remark.$key" => 'nullable|string|max:500',
        ]);

        DB::table('game_attendances')
            ->where('team_id', $teamId)
            ->where('play_week_id', $playWeekId)
            ->where('user_id', auth()->id())
            ->update(['remark' => trim($this->remark[$key])]);

        unset($this->remark[$key]);
    }

    public function getUserRemark($playWeekTeam, $attendance)
    {
        return $playWeekTeam->play_week_id == $attendance->play_week_id
            && $playWeekTeam->team_id == $attendance->team_id
            && auth()->id() === $attendance->user_id
            && $attendance->remark;
    }

    public function resetValues()
    {
        $this->reset(['remark']);
        $this->resetErrorBag();
    }

    public function render()
    {
        $playWeekTeams = PlayWeekTeam::with('team', 'playWeek', 'opponent')->get();
        $attendances = GameAttendance::with('user')->get();

        return view('livewire.games-attendance', compact('playWeekTeams', 'attendances'));
    }
}

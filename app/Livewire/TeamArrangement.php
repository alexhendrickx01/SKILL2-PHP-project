<?php

namespace App\Livewire;

use App\Models\GameAttendance;
use App\Models\Team;
use Livewire\Attributes\Layout;
use Livewire\Component;


class TeamArrangement extends Component
{
    public $date;
    public  $showTeamData = false;
    public $editingTeam = null;
    public $teamPlayers = [];


    /**
     * Initialize the component
     */
    public function mount($date): void
    {
        $this->date = $date;
        $this->initializeTeamPlayers();

        //dd($date); //2025-01-30
    }

    private function initializeTeamPlayers()
    {
        // Initialize team players with empty arrays
        $teams = Team::all();
        foreach ($teams as $team) {
            $this->teamPlayers[$team->id] = [];
        }
    }

    /**
     * Generate team arrangements
     */
    public function generateTeams()
    {
        // Get players who confirmed their attendance
        $attendances = GameAttendance::where('play_week_id',10)
            ->with(['user', 'user.seasonRegistration' => function($query) {
            $query->where('season_id', 10);
        }, 'user.seasonRegistration.ranking'])
            ->whereHas('user')
            ->whereHas('user.seasonRegistration', function($query) {
                $query->where('season_id', 10);
            })
            ->whereHas('user.seasonRegistration.ranking')
            ->get();

        $players = [];
        foreach ($attendances as $attendance) {
            if ($attendance->user) {
                // Handle both collection and single model cases
                $seasonReg = $attendance->user->seasonRegistration->first();

                if ($seasonReg && $seasonReg->ranking) {
                    $player = [
                        'index' => $seasonReg->ranking->player_index,
                        'name' => $attendance->user->first_name . ' ' . $attendance->user->last_name,
                        'ranking' => $seasonReg->ranking->name,
                    ];
                    $players[] = $player;
                }
            }
        }

        // Sort players by player_index (lowest to highest)
        usort($players, function($a, $b) {
            return $a['index'] - $b['index'];
        });

        // Get all teams ordered by team level (assuming team_level column exists)
        $teams = Team::orderBy('team_level')->get();
        $teamCount = $teams->count();

        // clear previous team arrangement
        $this->initializeTeamPlayers();

        // If we don't have enough players or teams, return early
        if (count($players) < 1 || $teamCount < 1) {
            $this->showTeamData = true;
            return;
        }

        // Distribute players following the rules
        // 1. Each team has max 4 players
        // 2. Players are sorted by player_index (already done)
        // 3. Maintain the team ranking rules

        $playersPerTeam = 4; // Fixed number of players per team
        $teamIds = $teams->pluck('id')->toArray();

        // Initialize team players arrays
        foreach ($teams as $team) {
            $this->teamPlayers[$team->id] = [];
        }
        // Distribute players across teams until teams are full or we run out of players
        $playerIndex = 0;
        $teamIndex = 0;

        while ($playerIndex < count($players)) {
            // If current team isn't full, add player
            if (count($this->teamPlayers[$teamIds[$teamIndex]]) < $playersPerTeam) {
                $this->teamPlayers[$teamIds[$teamIndex]][] = $players[$playerIndex];
                $playerIndex++;
            }

            // Move to next team
            $teamIndex = ($teamIndex + 1) % $teamCount;

            // If we've gone through all teams and they're all full, stop
            if ($teamIndex == 0) {
                $allTeamsFull = true;
                foreach ($teamIds as $id) {
                    if (count($this->teamPlayers[$id]) < $playersPerTeam) {
                        $allTeamsFull = false;
                        break;
                    }
                }
                if ($allTeamsFull) {
                    break;
                }
            }
        }
        $this->showTeamData = true;
    }


    public function cancelTeams()
    {
        // Hide the team data
        $this->showTeamData = false;
    }

    public  function manualTeamArrangements($team)
    {
        $this->editingTeam = $team; // Set the team being edited
    }

    public function stopManualEditing()
    {
        $this->editingTeam = null; // Reset the editing state
    }

    #[Layout('layouts.ttc-westel-layout')]
    public function render()
    {
        // Fetch all teams from the database
        $teams = Team::all();

        return view('livewire.team-arrangement',
            [
                'date' => $this->date,
                'teams' => $teams,
            ]);
    }
}

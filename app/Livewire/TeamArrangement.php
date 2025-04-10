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
     * Needed to display date in title
     */
    public function mount($date): void
    {
        $this->date = $date;
        //dd($date); //2025-01-30
    }


    /**
     * Generate team arrangements
     *  Only for Generate
     * works 10-4-2025 9:36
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
                $seasonReg = $attendance->user->seasonRegistration->first(); // get first from collection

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


        // Sort players by player_index (lowest to highest) and Rank
        usort($players, function($a, $b) {
            // Sort by ranking first
            if ($a['ranking'] != $b['ranking']) {
                return strcmp($a['ranking'], $b['ranking']);
            }
            //sort by player_index
            return $a['index'] - $b['index'];
        });

        // Get all teams ordered by namel (assuming name column exists)
        $teams = Team::orderBy('name')->get();
        $teamCount = $teams->count();

        /** Distribute players following the rules
        * 1. Each team has max 4 players
        * 2. Players are sorted by player_index (already done)
        * 3. Maintain the team ranking rules
         */

        // Initialize team players arrays
        foreach ($teams as $team) {
            $this->teamPlayers[$team->id] = [];
        }

        $teamIds = $teams->pluck('id')->toArray();
        $positions = 4; // Fixed number of players per team

        // Initialize a matrix to represent all positions in all teams
        $teamMatrix = [];
        for ($t = 0; $t < $teamCount; $t++) {
            for ($p = 0; $p < $positions; $p++) {
                $teamMatrix[$t][$p] = null;
            }
        }

        // Process players in order of their index
        foreach ($players as $player) {
            $placed = false;

            // For each team (starting from Team A)
            for ($t = 0; $t < $teamCount && !$placed; $t++) {
                // For each position in team (1-4)
                for ($p = 0; $p < $positions && !$placed; $p++) {
                    // Check if position is empty
                    if ($teamMatrix[$t][$p] === null) {
                        // Check if player can be placed in this position (position <= player index)
                        $positionIndex = $t * $positions + $p + 1; // Calculate overall position index (1-20)

                        if ($positionIndex <= $player['index']) {
                            $teamMatrix[$t][$p] = $player;
                            $placed = true;
                        }
                    }
                }
            }
        }

        // Convert the matrix back to teamPlayers array
        for ($t = 0; $t < $teamCount; $t++) {
            $nonNullPlayers = array_filter($teamMatrix[$t], function($player) {
                return $player !== null;
            });

            $this->teamPlayers[$teamIds[$t]] = array_values($nonNullPlayers);
        }

        $this->showTeamData = true;
    }

    /**
     * remove player from team
     *  Only for Generate
     *  works 10-4-2025 9:45
     */
    public function cancelTeams()
    {
        // Hide the team data
        $this->showTeamData = false;
    }

    /**
     * remove player from team
     *  Works for  Generate and Manual
     *  works 10-4-2025 10:34
     */
    public function removePlayer($teamId, $playerIndex)
    {
        // Remove the player from the team
        if (isset($this->teamPlayers[$teamId][$playerIndex])) {
            unset($this->teamPlayers[$teamId][$playerIndex]);
            //$this->teamPlayers[$teamId] = array_values($this->teamPlayers[$teamId]); // Reindex the array
        }
    }

    /**
     * add player from team
     *  Works for  Generate and Manual
     *  works
     */


    /**
     * Mannual team arrangements
     */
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

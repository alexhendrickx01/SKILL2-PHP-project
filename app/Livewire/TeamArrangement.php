<?php

namespace App\Livewire;

use App\Livewire\Forms\TeamArrangementForm;
use App\Models\GameAttendance;
use App\Models\Selection;
use App\Models\Team;
use App\Traits\SweetAlertTrait;
use Livewire\Attributes\Layout;
use Livewire\Component;


class TeamArrangement extends Component
{
    use sweetAlertTrait;

    public $date; // used to get the date

    public $editingTeam = null; // used for manual arrangements
    public  $showTeamData = false; // used for team arrangements
    public $teamPlayers = []; // used for team arrangements
    public $currentTeamId = null; // Used to track the current team ID in the modal
    public $currentTeamName = null; //used for modal
    public $availablePlayers = [];
    public $selectedPlayers = [];

    public $showModal = false; //used for modal
    public $showSaveModal = false; // Controls the save modal visibility
    public TeamArrangementForm $TeamArrangementForm;
    public $isViewingSavedSelection = false; // Flag to check if saved selections are being viewed


    /**
     * Initialize the component
     * Needed to display date in title
     */
    public function mount($date): void
    {
        $this->date = $date;
        //dd($date); //2025-01-30
    }

    protected function fetchPlayers($excludePlayerIds =[])
    {
        return GameAttendance::where('play_week_id', 10)
            ->with(['user', 'user.seasonRegistration' => function($query) {
                $query->where('season_id', 10);
            }, 'user.seasonRegistration.ranking'])
            ->whereHas('user')
            ->whereHas('user.seasonRegistration', function($query) {
                $query->where('season_id', 10);
            })
            ->whereHas('user.seasonRegistration.ranking')
            ->when(!empty($excludePlayerIds), function($query) use ($excludePlayerIds) {
                $query->whereNotIn('user_id', $excludePlayerIds);
            })
            ->get()
            ->map(function($attendance) {
                return [
                    'id' => $attendance->user_id, // Add the user_id key
                    'index' => $attendance->user->seasonRegistration->first()?->ranking->player_index ?? 404,
                    'name' => $attendance->user->first_name . ' ' . $attendance->user->last_name,
                    'ranking' => $attendance->user->seasonRegistration->first()?->ranking->name ?? 'Unknown',
                ];
            })
            ->sortBy('index')
            ->values()
            ->toArray();
    }


    /**
     * Generate team arrangements
     *  Only for Generate
     * works 10-4-2025 15:12
     */
    public function generateTeams(): void
    {
        $players = $this->fetchPlayers(); // call fetchPlayers method to get players

        // Sort players by player_index (already done in fetchPlayers)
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
     * CANCEL generated selections
     *  Only for Generate
     *  works 10-4-2025 9:45
     */
    public function cancelTeams(): void
    {
        // Hide the team data
        $this->showTeamData = false;
    }

    /**
     * SAVE selections
     *  Only for Generate
     *  works
     */
    public function openSaveModal(): void
    {
        $this->showSaveModal = true; // Show the save modal
    }
    public function closeSaveModal(): void
    {
        $this->showSaveModal = false; // Hide the save modal
    }
    public function saveTeams(): void
    {
        foreach ($this->teamPlayers as $teamId => $players) {
            foreach ($players as $player) {
                $this->TeamArrangementForm->fill([
                    'user_id' => $player['id'],
                    'team_id' => $teamId,
                    'play_week_id' => 10, // Replace with the actual play week ID
                ]);

                $this->TeamArrangementForm->create(); // Save the selection
            }
        }
        $this->closeSaveModal(); // Close the modal after saving
        $this->swalToast("De selectie is succesvol opgeslagen", 'info', ['icon' => 'success']);
    }


    /**
     * REMOVE player from team
     *  Works for  Generate and Manual
     *  works 10-4-2025 10:34
     */
    public function removePlayer($teamId, $playerIndex): void
    {
        // Remove the player from the team
        if (isset($this->teamPlayers[$teamId][$playerIndex])) {
            unset($this->teamPlayers[$teamId][$playerIndex]);
            //$this->teamPlayers[$teamId] = array_values($this->teamPlayers[$teamId]); // Reindex the array
        }
    }

    /**
     * ADD player from team with modal
     *  Works for  Generate and Manual
     *  works 10-4-2025 16:15
     */
    public function openModal($teamId): void
    {
        $this->currentTeamId = $teamId; // Set the current team ID
        $this->currentTeamName = Team::find($teamId)->name; // Fetch and set the team name
        $this->loadAvailablePlayers(); // Load available players for the modal
        $this->showModal = true; // Show the modal
    }

    protected function loadAvailablePlayers(): void
    {
        $playerIds = collect($this->getAllTeamPlayerIds())->flatten()->toArray();
        $this->availablePlayers = $this->fetchPlayers($playerIds); // Exclude already assigned players
    }

    private function getAllTeamPlayerIds()
    {
        // Return a flattened array of player IDs that are already assigned to teams
        return collect($this->teamPlayers)
            ->flatten(1)
            ->pluck('id')
            ->toArray();
    }

    public function addPlayer($playerId): void
    {
        if (!in_array($playerId, $this->selectedPlayers)) {
            $this->selectedPlayers[] = $playerId; // Add the selected player ID to the array
        }
    }

    public function saveSelectedPlayers(): void
    {
        if (!isset($this->teamPlayers[$this->currentTeamId])) {
            $this->teamPlayers[$this->currentTeamId] = [];
        }

        foreach ($this->selectedPlayers as $playerId) {
            // Fetch the full player details from availablePlayers
            $player = collect($this->availablePlayers)->firstWhere('id', $playerId);

            if ($player && !collect($this->teamPlayers[$this->currentTeamId])->pluck('id')->contains($playerId)) {
                $this->teamPlayers[$this->currentTeamId][] = $player;
            }
        }

        $this->selectedPlayers = [];
        $this->closeAddPlayerModal();
    }

    public function closeAddPlayerModal(): void
    {
        $this->showModal = false;
    }



    /**
     * Mannual team arrangements
     */
    public  function manualTeamArrangements($team): void
    {
        $this->editingTeam = $team; // Set the team being edited
    }

    public function stopManualEditing(): void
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







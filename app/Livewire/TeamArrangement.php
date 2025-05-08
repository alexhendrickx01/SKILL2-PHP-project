<?php

namespace App\Livewire;

use App\Livewire\Forms\TeamArrangementForm;
use App\Models\GameAttendance;
use App\Models\PlayWeek;
use App\Models\Season;
use App\Models\Team;
use App\Traits\SweetAlertTrait;
use Carbon\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Component;


class TeamArrangement extends Component
{
    use sweetAlertTrait;

    public $date; // used to get the date
    public $play_week_id; // dynamically set play week ID
    public $season_id; // dynamically set season ID

    public $editTeam = null; // used for manual arrangements
    public $isManualEditMode = false; // used for manual arrangements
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

    public $has_matches_saturday = false;
    public $has_matches_sunday = false;


    /**
     * Initialize the component
     * Needed to get the date, play_week_id and season_id
     * works 10-4-2025 21:08
     */
    public function mount($date): void
        {
            $this->date = $date;

          // Get the play_week_id for the given date
          $this->play_week_id = PlayWeek::getPlayWeekIdByDate($date)
          ?? throw new \Exception("No play week found for the given date: $date");
          // Get the active season ID
          $this->season_id = Season::getActiveSeasonId()
          ?? throw new \Exception("No active season found.");

            // Check for weekend matches
            $this->checkWeekendMatches();
        }


    public function checkWeekendMatches(): void
    {
        $saturday = Carbon::parse($this->date)->startOfDay();
        $sunday = $saturday->copy()->addDay();

        $this->has_matches_saturday = GameAttendance::where('play_week_id', $this->play_week_id)
            ->whereDate('created_at', $saturday)
            ->exists();

        $this->has_matches_sunday = GameAttendance::where('play_week_id', $this->play_week_id)
            ->whereDate('created_at', $sunday)
            ->exists();
    }

    /**
     * global function to get the players
     * get the nessesary data to create a selection
     * works 10-4-2025 21:08
     */
    protected function fetchPlayers($excludePlayerIds =[]): array
    {
        $query = GameAttendance::where('play_week_id', $this->play_week_id) // Use dynamic play_week_id
            ->with([
                'user',
                'user.seasonRegistration' => function($query) {
                    $query->where('season_id', $this->season_id); // Use dynamic season_id
                },
                'user.seasonRegistration.ranking'
            ])
            ->whereHas('user.seasonRegistration', function($query) {
                $query->where('season_id', $this->season_id) // Use dynamic season_id
                    ->whereHas('ranking');
            });

        if(!empty($excludePlayerIds)) {
            $query->whereNotIn('user_id', $excludePlayerIds);
        }

        return $query->get()
            ->map(function($attendance) {
                $registration = $attendance->user->seasonRegistration->first();
                return [
                    'id' => $attendance->user_id,
                    'index' => $registration?->ranking->player_index,
                    'name' => $attendance->user->first_name . ' ' . $attendance->user->last_name,
                    'ranking' => $registration?->ranking->name,
                ];
            })
            ->sortBy('index')
            ->values()
            ->toArray();
    }

    /**
     * Generate team arrangements
     *  Only for Generate
     * works 10-4-2025 21:14
     */
    public function generateTeams(): void
    {
        $players = $this->fetchPlayers(); // fetchPlayers method to get players
        $teams = Team::orderBy('name')->get();
        $positions = 4; // Max players per team
        /** Distribute players following the rules
         * 1. Each team has max 4 players
         * 2. Players are sorted by player_index
         * 3. Maintain the team ranking rules
         */
        // Initialize teamPlayers array
        foreach ($teams as $team) {
            $this->teamPlayers[$team->id] = [];
        }

        // Distribute players across teams
        foreach ($players as $player) {
            foreach ($teams as $team) {
                if (count($this->teamPlayers[$team->id]) < $positions) {
                    $this->teamPlayers[$team->id][] = $player;
                    break; // Move to the next player
                }
            }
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
        $this->showTeamData = false; // Hide the team data
        $this->teamPlayers = []; // Reset the team players to clear the generated selections
    }

    /**
     * SAVE selections
     *  Only for Generate
     *  works 10-4-2025 21:31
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
            // Check if the team has fewer than 4 players
            if (count($players) < 4) {
                $this->swalToast("Ploeg $teamId moet minstens 4 spelers hebben om op te slaan.", 'error', ['icon' => 'error']);
                return; // Stop the save operation
            }
        }
        // Save the teams if all validations pass
        foreach ($this->teamPlayers as $teamId => $players) {
            foreach ($players as $player) {
                $this->TeamArrangementForm->fill([
                    'user_id' => $player['id'],
                    'team_id' => $teamId,
                    'play_week_id' => $this->play_week_id, // Use the actual play week ID
                ]);
                $this->TeamArrangementForm->create(); // Save the selection
            }
        }
        $this->closeSaveModal(); // Close the modal after saving
        $this->isViewingSavedSelection = true; // Set the flag to view saved selections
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
            $this->teamPlayers[$teamId] = array_values($this->teamPlayers[$teamId]); // Reindex the array
        }
    }

    /**
     * ADD player from team with modal
     *  Works for  Generate and Manual
     *  works 10-4-2025 16:15
     */
    public function openModal($teamId): void
    {
        $team = Team::findOrFail($teamId); // Fetch the team or throw an exception if not found
        $this->currentTeamId = $team->id; // Set the current team ID
        $this->currentTeamName = $team->name; // Set the team name
        $this->availablePlayers = $this->fetchPlayers($this->getAllTeamPlayerIds()); // Load available players
        $this->showModal = true; // Show the modal
    }

    protected function loadAvailablePlayers(): void
    {
        $this->availablePlayers = $this->fetchPlayers(
            collect($this->teamPlayers)->flatten(1)->pluck('id')->toArray()
        );
    }

    private function getAllTeamPlayerIds(): array
    {
        return collect($this->teamPlayers)
            ->flatten(1)
            ->pluck('id')
            ->toArray();
    }

    public function addPlayer($playerId): void
    {
        if (!in_array($playerId, $this->selectedPlayers, true)) {
            $this->selectedPlayers[] = $playerId; // Add the selected player ID to the array
        }
    }

    public function saveSelectedPlayers(): void
    {
        $this->teamPlayers[$this->currentTeamId] = $this->teamPlayers[$this->currentTeamId] ?? []; // Initialize if not set

        // Get the current number of players in the team
        $currentPlayerCount = count($this->teamPlayers[$this->currentTeamId]);
        // Calculate how many more players can be added
        $remainingSlots = 4 - $currentPlayerCount;

        if ($remainingSlots <= 0) {
            $this->swalToast("Het team heeft al het maximum aantal spelers (4).", 'error', ['icon' => 'error']);
            return;
        }

        //Filter selected players to exclude already-added ones
        $existingPlayerIds = collect($this->teamPlayers[$this->currentTeamId])->pluck('id')->toArray();
        $newPlayerIds = array_diff($this->selectedPlayers, $existingPlayerIds);

        // Limit the number of new players to the remaining slots
        $newPlayerIds = array_slice($newPlayerIds, 0, $remainingSlots);

        foreach ($newPlayerIds as $playerId) {
            // Fetch the full player details from availablePlayers
            $player = collect($this->availablePlayers)->firstWhere('id', $playerId);

            if ($player) {
                $this->teamPlayers[$this->currentTeamId][] = $player;
            }
        }
        $this->selectedPlayers = []; // Clear selected players
        $this->closeAddPlayerModal(); // Close the modal

    }

    public function closeAddPlayerModal(): void
    {
        $this->showModal = false;
        $this->loadAvailablePlayers(); // Reload available players
    }

    /**
     * UPDATE player_index
     *  For Users CRUD, updating the player_index
     *  works 10-4-2025
     */
    /*
    public function updatePlayerIndex($userId, $newRanking): void
    {
        // Fetch all players sorted by ranking and player_index
        $players = User::whereHas('ranking')
            ->with('ranking')
            ->orderBy('ranking.name', 'asc')
            ->orderBy('ranking.player_index', 'asc')
            ->get();

        // Group players by ranking
        $groupedPlayers = $players->groupBy('ranking.name');

        // Calculate the new player_index for the new ranking
        $newRankingPlayers = $groupedPlayers[$newRanking] ?? collect();
        $newPlayerIndex = $newRankingPlayers->max('ranking.player_index') + 1;

        // Ensure the new player_index respects the hierarchy
        foreach ($groupedPlayers as $rank => $rankPlayers) {
            if ($rank > $newRanking) {
                $newPlayerIndex = max($newPlayerIndex, $rankPlayers->min('ranking.player_index') + 1);
            }
        }

        // Update the player's ranking and player_index
        $user = User::findOrFail($userId);
        $user->ranking->update([
            'name' => $newRanking,
            'player_index' => $newPlayerIndex,
        ]);

        // Recalculate player_index for the old ranking group
        $this->recalculatePlayerIndexes($groupedPlayers);
    }

    protected function recalculatePlayerIndexes($groupedPlayers): void
    {
        foreach ($groupedPlayers as $rank => $rankPlayers) {
            $rankPlayers = $rankPlayers->sortBy('ranking.player_index')->values();
            foreach ($rankPlayers as $index => $player) {
                $player->ranking->update(['player_index' => $index]);
            }
        }
    }
*/


    /**
     * Mannual team arrangements
     * Only for Manual
     * works 11-4-2025 9:23
     */
    public  function manualTeamArrangements($teamId): void
    {
        $this->editTeam = $teamId; // Set the team being edited
        $this->showTeamData = true; // Ensure team data is displayed
    }

    public function enableManualEditMode(): void
    {
        $this->isManualEditMode = true;
        $this->showTeamData = true; // Make sure this is also set to true
    }

    public function stopManualEdit(): void
    {
        // Reset the players for the team being edited
        if ($this->editTeam !== null) {
            $this->teamPlayers[$this->editTeam] = []; // Clear the players for the specific team
        }
        $this->isManualEditMode = false;
        $this->editTeam = null; // Reset the team being edited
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
                'has_matches_saturday' => $this->has_matches_saturday,
                'has_matches_sunday' => $this->has_matches_sunday,
            ]);
    }
}







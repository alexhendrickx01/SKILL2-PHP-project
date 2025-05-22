<?php
// brent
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

#[Layout('layouts.ttc-westel-layout', ['developer' => 'Brent Paessens - R0888481','title' => 'Ploegopstellingen beheren'])]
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

        }


    /**
     * date format to show correct dates
     * works 8-5-2025 10:41
     */
    public function getFormattedDateRange(): string
    {
        $date = Carbon::parse($this->date);

        if ($date->isSaturday()) {
            // If the date is Sunday, show Saturday - Sunday
            $currentDay = $date->format('d/m');
            $previousDay = $date->subDay()->format('d/m');
            return "{$previousDay} - {$currentDay}";
        }

        if ($date->isFriday()) {
            // If the date is Saturday, show Saturday - Sunday
            $currentDay = $date->format('d/m');
            $nextDay = $date->addDay()->format('d/m');
            return "{$currentDay} - {$nextDay}";
        }
        // Default case (if needed)
        return $date->format('d/m');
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
        $players = collect($this->fetchPlayers()); // fetchPlayers method to get players - convert array to collection
        $teams = Team::orderBy('name')->get();
        $positions = 4; // Max players per team

        // Define minimum player_index for each team
        $teamMinPlayerIndex  = [
            'A' => 1,
            'B' => 5,
            'C' => 9,
            'D' => 13,
            'E' => 17,
        ];
        /** Distribute players following the rules
         * 1. Each team has max 4 players
         * 2. Players are sorted by player_index
         * 3. Maintain the team ranking rules
         */
        // Initialize teamPlayers array
        foreach ($teams as $team) {
            $this->teamPlayers[$team->id] = [];
            $teamLetter = substr($team->name, -1); // Get the team letter (A, B, C, D, or E)
            $minIndex = $teamMinPlayerIndex[$teamLetter] ?? 1; // Default to 1 if not found

            // Filter eligible players for this team based on their player_index
            $eligiblePlayers = $players->filter(function($player) use ($minIndex) {
                return $player['index'] >= $minIndex; // Use 'index' instead of 'player_index'
            });

            // Get the eligible players for this team
            $teamEligiblePlayers = $eligiblePlayers->take($positions)->toArray();

            // Add the eligible players to the team
            foreach ($teamEligiblePlayers as $player) {
                $this->teamPlayers[$team->id][] = $player;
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
        $this->editTeam = null; // Reset the edit team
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
        // Check if all teams are empty
        $allTeamsEmpty = collect($this->teamPlayers)->every(fn($players) => count($players) === 0);

        if ($allTeamsEmpty) {
            $this->swalToast("Er zijn geen wijzigingen aangebracht.", 'info', ['icon' => 'info']);
            return; // Stop the save operation
        }

        foreach ($this->teamPlayers as $teamId => $players) {
            // Skip validation for teams with 0 players
            if (count($players) === 0) {
                continue; // Skip this team
            }
            // Check if the team has fewer than 4 players
            if (count($players) < 4) {
                $teamLetter = Team::find($teamId)?->name[-1] ?? $teamId;
                $this->swalToast("Ploeg $teamLetter moet minstens 4 spelers hebben om op te slaan.", 'error', ['icon' => 'error']);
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
        $team = Team::findOrFail($teamId);
        $this->currentTeamId = $team->id;
        $this->currentTeamName = $team->name;

        // Determine the minimum player_index for this team
        $teamMinPlayerIndex = [
            'A' => 1,
            'B' => 5,
            'C' => 9,
            'D' => 13,
            'E' => 17,
        ];
        $teamLetter = substr($team->name, -1);
        $minIndex = $teamMinPlayerIndex[$teamLetter] ?? 1;

        // Get all players already assigned to teams
        $assignedPlayerIds = $this->getAllTeamPlayerIds();

        // Get available players, excluding those already assigned
        $allPlayers = collect($this->fetchPlayers());
        $this->availablePlayers = $allPlayers
            ->filter(function($player) use ($minIndex, $assignedPlayerIds) {
                // Filter by minimum index and exclude already assigned players
                return $player['index'] >= $minIndex && !in_array($player['id'], $assignedPlayerIds);
            })
            ->values()
            ->toArray();

        $this->showModal = true;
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







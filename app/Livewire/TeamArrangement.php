<?php

namespace App\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Component;

class TeamArrangement extends Component
{
    public $date;
    public  $showTeamData = false;
    public $editingTeam = null;

    public $playersPloegA = [];
    public $playersPloegB = [];
    public $playersPloegC = [];
    public $playersPloegD = [];
    public $playersPloegE = [];


    /**
     * Initialize the component
     */
    public function mount($date)
    {
        $this->date = $date;
        $this->loadTeamData();
    }

    /**
     * Load team data from database
     */
    private function loadTeamData()
    {
        // Assuming you have a model structure that allows you to fetch players by team
        // This is a placeholder - adjust according to your actual database structure

        // Example query for Team A players
        // $this->playersPloegA = Player::where('team_id', 'A')
        //     ->where('play_day', $this->date)
        //     ->get();

        // For now, let's load some sample data
        // Replace this with your actual data loading logic
        $this->playersPloegA = $this->getSamplePlayers('A');
        $this->playersPloegB = $this->getSamplePlayers('B');
        $this->playersPloegC = $this->getSamplePlayers('C');
        $this->playersPloegD = $this->getSamplePlayers('D');
        $this->playersPloegE = $this->getSamplePlayers('E');
    }

    /**
     * Sample data - replace with your actual database queries
     */
    private function getSamplePlayers($team)
    {
        // This is just placeholder data
        // In your real implementation, you'd fetch this from your database
        if ($team === 'A') {
            return [
                (object)['index' => 2, 'name' => 'Tommy Voet', 'rank' => 'C2'],
                (object)['index' => 2, 'name' => 'Martijn Claes', 'rank' => 'C2'],
                (object)['index' => 8, 'name' => 'Michiel Huygens', 'rank' => 'D0'],
                (object)['index' => 8, 'name' => 'Kristof Sels', 'rank' => 'D0'],
            ];
        } elseif ($team === 'B') {
            return [
                (object)['index' => 8, 'name' => 'Stefan Hermans', 'rank' => 'D0'],
                (object)['index' => 11, 'name' => 'Guy De Peuter', 'rank' => 'D2'],
                (object)['index' => 11, 'name' => 'Geert De Rover', 'rank' => 'D2'],
                (object)['index' => 17, 'name' => 'Cas Smith', 'rank' => 'E2'],
            ];
        } elseif ($team === 'C') {
            return [
                (object)['index' => 11, 'name' => 'Stefan Hermans', 'rank' => 'D2'],
                (object)['index' => 13, 'name' => 'Guy De Peuter', 'rank' => 'D6'],
                (object)['index' => 17, 'name' => 'Geert De Rover', 'rank' => 'E2'],
                (object)['index' => 22, 'name' => 'Cas Smith', 'rank' => 'E4'],
            ];
        } elseif ($team === 'D') {
            return [
                (object)['index' => 17, 'name' => 'Stefan Hermans', 'rank' => 'E2'],
                (object)['index' => 22, 'name' => 'Guy De Peuter', 'rank' => 'E4'],
                (object)['index' => 22, 'name' => 'Geert De Rover', 'rank' => 'E4'],
                (object)['index' => 22, 'name' => 'Cas Smith', 'rank' => 'E4'],
            ];
        } elseif ($team === 'E') {
            return [
                (object)['index' => 22, 'name' => 'Stefan Hermans', 'rank' => 'E4'],
                (object)['index' => 30, 'name' => 'Guy De Peuter', 'rank' => 'NG'],
                (object)['index' => 30, 'name' => 'Geert De Rover', 'rank' => 'NG'],
                (object)['index' => 30, 'name' => 'Cas Smith', 'rank' => 'NG'],
            ];
        }
        return [];
    }

    /**
     * Generate team arrangements
     */
    public function generateTeamArrangements() // function when the button is pressed to fill in all the teams
    {
        // Add your logic to generate team arrangements here
        // This is a placeholder for your actual implementation

        // For example, you might call a service or repository method:
        // $this->teamService->generateArrangements($this->date);

        // After generating arrangements, reload the team data
        $this->loadTeamData();

        $this->showTeamData = true;
    }
    public function cancelTeamArrangements()
    {
        // Reset the team data to its initial state
        $this->playersPloegA = [];
        $this->playersPloegB = [];
        $this->playersPloegC = [];
        $this->playersPloegD = [];
        $this->playersPloegE = [];

        // Hide the team data
        $this->showTeamData = false;
    }
    // add function to save teams

    // add remove function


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
        return view('livewire.team-arrangement', ['date' => $this->date]);
    }
}

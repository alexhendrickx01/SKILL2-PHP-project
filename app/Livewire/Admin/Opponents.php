<?php

namespace App\Livewire\Admin;

use App\Models\GameAttendance;
use App\Models\Opponent;
use App\Models\PlayWeek;
use App\Models\PlayWeekTeam;
use App\Models\Season;
use Livewire\Attributes\Layout;
use Livewire\Component;

class Opponents extends Component
{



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

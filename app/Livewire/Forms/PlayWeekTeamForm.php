<?php
// Alex Hendrickx - r0892196

namespace App\Livewire\Forms;

use App\Models\PlayWeek;
use App\Models\PlayWeekTeam;
use Livewire\Attributes\Validate;
use Livewire\Form;

class PlayWeekTeamForm extends Form
{
    public $id = null;

    #[Validate('required')]
    public $team_id = null;

    #[Validate('required')]
    public $play_day = null;

    #[Validate('required', 'date_format:H:i')]
    public $play_hour = null;

    #[Validate('required', 'boolean')]
    public $home = null;

    #[Validate('required')]
    public $opponent_id = null;

    public function create(): bool
    {

        // Stap 1: Zoek de juiste PlayWeek waarin de play_day valt
        $matchingPlayWeek = PlayWeek::whereDate('start_date', '<=', $this->play_day)
            ->whereDate('end_date', '>=', $this->play_day)
            ->first();

        // Stap 2: Check of er iets gevonden is
        if (!$matchingPlayWeek) {
            // Optioneel: afhandelen als er geen juiste PlayWeek gevonden wordt
            return false;
        }

        // Stap 3: Gebruik de id
        $this->play_week_id = $matchingPlayWeek->id;


        PlayWeekTeam::create([
            'team_id' => $this->team_id,
            'play_week_id' => $this->play_week_id,
            'play_day' => $this->play_day,
            'play_hour' => $this->play_hour,
            'home' => $this->home,
            'opponent_id' => $this->opponent_id,
        ]);

        return true;
    }



    public function update(PlayWeekTeam $playWeekTeam): void
    {
        // Stap 1: Valideer de input
        $this->validate();

        // Stap 2: Bereken opnieuw de play_week_id, net zoals in create()
        $matchingPlayWeek = PlayWeek::whereDate('start_date', '<=', $this->play_day)
            ->whereDate('end_date', '>=', $this->play_day)
            ->first();

        if (!$matchingPlayWeek) {
            // Fallback (optioneel): bijvoorbeeld een exceptie gooien of returnen
            throw new \Exception('Geen geldige speeldag gevonden voor deze datum.');
        }

        $this->play_week_id = $matchingPlayWeek->id;

        // Stap 3: Update de record
        $playWeekTeam->update([
            'team_id' => $this->team_id,
            'play_week_id' => $this->play_week_id,
            'play_day' => $this->play_day,
            'play_hour' => $this->play_hour,
            'home' => $this->home,
            'opponent_id' => $this->opponent_id,
        ]);
    }
}

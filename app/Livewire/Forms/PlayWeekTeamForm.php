<?php
// Alex Hendrickx - r0892196

namespace App\Livewire\Forms;

use App\Models\PlayWeekTeam;
use Livewire\Attributes\Validate;
use Livewire\Form;

class PlayWeekTeamForm extends Form
{
    public $id = null;

    #[Validate('required', 'string', 'min:2')]
    public $opponent = null;

    #[Validate('required', 'date')]
    public $play_day = null;

    #[Validate('required', 'date_format:H:i:s')]
    public $play_hour = null;

    #[Validate('required', 'in:A,B,C,D,E')]
    public $team = null;




    public function update(PlayWeekTeam $playWeekTeam): void
    {



        $playWeekTeam->opponent->update(['name' => $this->opponent]);

        $this->validate();

        $playWeekTeam->update([
            'play_day' => $this->play_day,
            'play_hour' => $this->play_hour,
            'team' => $this->team,
        ]);
    }
}

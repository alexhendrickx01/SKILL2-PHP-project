<?php

namespace App\Livewire\Forms;

use App\Models\GameAttendance;
use App\Models\Selection;
use Livewire\Attributes\Validate;
use Livewire\Form;

class TeamArrangementForm extends Form
{
    public $id = null;
    #[Validate('required|exists:users,id')]
    public $user_id = null;
    #[Validate('required')]
    public $team_id = null;
    #[Validate('required')]
    public $play_week_id = null;


    // Create a new selection record
    public function create(): void
    {
        $this->validate();
        // Create the selection
         Selection::create([
            'user_id' => $this->user_id,
            'team_id' => $this->team_id,
            'play_week_id' => $this->play_week_id,
        ]);
    }
}

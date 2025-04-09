<?php

namespace App\Livewire\Forms;

use Livewire\Attributes\Validate;
use Livewire\Form;

class TeamArrangementForm extends Form
{
    public $id = null;
    #[Validate('required')]
    public $user_id = null;
    #[Validate('required')]
    public $team_id = null;
    #[Validate('required')]
    public $play_week_id = null;



}

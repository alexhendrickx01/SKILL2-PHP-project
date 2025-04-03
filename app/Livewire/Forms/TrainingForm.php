<?php

namespace App\Livewire\Forms;

use App\Models\Training;
use App\Models\TrainingDay;
use App\Models\TrainingType;
use App\Models\User;
use Carbon\Carbon;
use Livewire\Attributes\Validate;
use Livewire\Form;

class TrainingForm extends Form
{
    public $id = null;

    #[Validate('required')]
    public $training_day_id = null;

    #[Validate('required|exists:training_types,id')]
    public $training_type_id = null;

    #[Validate('nullable|exists:users,id')]
    public $user_id = null;

    #[Validate('required|date_format:H:i')]
    public $startTime = null;

    #[Validate('required|date_format:H:i|after:startTime')]
    public $endTime = null;

    #[Validate('required|date_format:d-m-Y')]
    public $date = null;

    public function create(): void
    {
        if ($this->user_id == null) {
            $this->training_type_id = 2;
            $this->user_id = null;
        } else {
            $this->training_type_id = 1;
        }

        // Convert the date to the desired format
        $formattedDate = Carbon::createFromFormat('Y-m-d', $this->date)->format('d/m/Y');

        $trainingDay = TrainingDay::create([
            'date' => $formattedDate,
        ]);

        $this->training_day_id = $trainingDay->id;
        Training::create([
            'training_day_id' => $this->training_day_id,
            'training_type_id' => $this->training_type_id,
            'user_id' => $this->user_id,
            'startTime' => $this->startTime,
            'endTime' => $this->endTime,
        ]);
    }

    public function update(Training $training): void
    {
        $this->validate();
        $training->update([
            'training_day_id' => $this->training_day_id,
            'training_type_id' => $this->training_type_id,
            'user_id' => $this->user_id,
            'startTime' => $this->startTime,
            'endTime' => $this->endTime,
            'date' => $this->date,
        ]);
    }
}

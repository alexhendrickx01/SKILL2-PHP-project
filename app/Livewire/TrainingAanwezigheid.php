<?php

namespace App\Livewire;

use App\Models\Training;
use App\Models\TrainingAttendance;
use App\Models\User;
use Livewire\Component;

class TrainingAanwezigheid extends Component
{
    public function render()
    {
        $trainings = Training::with(  'trainingDay', 'trainingType', 'users', 'trainingAttendances')->get();
        $attendances = TrainingAttendance::with('user')->get();
        return view('livewire.training-aanwezigheid', compact('trainings', 'attendances'));
    }
}

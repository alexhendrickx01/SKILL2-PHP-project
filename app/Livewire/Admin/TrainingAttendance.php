<?php

namespace App\Livewire\Admin;

use App\Models\Training;
use Livewire\Attributes\Layout;
use Livewire\Component;

class TrainingAttendance extends Component
{
    // sort properties
    public $sortColumn = 'name';
    public $sortOrder = 'asc';

    #[Layout('layouts.ttc-westel-layout', ['title' => 'Training Attendance', 'description' => 'Als trainer kan ik mijn eigen trainingen inplannen.',])]

    public function render()
    {
        $trainings = Training::withCount('trainingDay')
            ->orderBy($this->sortColumn, $this->sortOrder)
            ->get();

        return view('livewire.admin.training-attendance', compact('trainings'));
    }
}

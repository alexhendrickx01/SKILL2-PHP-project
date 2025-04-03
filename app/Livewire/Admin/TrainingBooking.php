<?php

namespace App\Livewire\Admin;

use App\Livewire\Forms\TrainingForm;
use App\Models\Training;
use App\Traits\SweetAlertTrait;
use Carbon\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Component;

class TrainingBooking extends Component
{
    use SweetAlertTrait;

    // sort properties
    public $sortColumn = 'name';
    public $sortOrder = 'asc';
    public $showModal = false;
    public TrainingForm $form;

    public $currentTraining;


    #[Layout('layouts.ttc-westel-layout', ['title' => 'Training Inplannen', 'description' => 'Als trainer kan ik mijn eigen trainingen inplannen.',])]

    public function mount()
    {
        $this->form->fill([
            'date' => now()->format('Y-m-d'), // Standaard de dag van vandaag
            'startTime' => Carbon::now()->addHours(3)->format('H:i'), // Uur en minuut van nu
            'endTime' => Carbon::now()->addHours(5)->format('H:i'), // Uur en minuut van nu + 2 uur
        ]);
    }

    public function editTraining(Training $training)
    {
//        $this->form->reset();
//        $this->resetErrorBag();

        $this->resetErrorBag();
        $training->load('trainingDay');

        // Controleer of de datum bestaat en converteer deze
        $date = optional($training->trainingDay)->date;
        $parsedDate = Carbon::createFromFormat('d/m/Y', $date)->format('Y-m-d');


        $this->form->fill([
            'id' => $training->id,
            'training_day_id' => $training->training_day_id,
            'training_type_id' => $training->training_type_id,
            'user_id' => $training->user_id,
            'startTime' => $training->startTime,
            'endTime' => $training->endTime,
            'date' => $parsedDate,
        ]);
        $this->showModal = true;
    }

    public function createTraining(): void
    {

        $this->form->create();
        $formattedDate = Carbon::createFromFormat('Y-m-d', $this->form->date)->format('d/m/Y');

        $this->swalToast("A training on <b><i>{$formattedDate}</i></b> has been created at <b><i>{$this->form->startTime}</i></b> until <b><i>{$this->form->endTime}</i></b>",
            'info', [
                'icon' => 'success'
            ]);
    }

    public function render()
    {
        $trainings = Training::with('user')
            ->orderBy($this->sortColumn, $this->sortOrder)
            ->get();

        $unique_trainings = $trainings->unique('user_id');  // Unieke trainers

        return view('livewire.admin.training-booking', compact('trainings', 'unique_trainings'));
    }
}

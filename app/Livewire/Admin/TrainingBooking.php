<?php

namespace App\Livewire\Admin;

use App\Livewire\Forms\TrainingForm;
use App\Models\Training;
use App\Models\TrainingDay;
use App\Models\Type;
use App\Models\User;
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


    #[Layout('layouts.ttc-westel-layout', ['title' => 'Training Inplannen', 'description' => 'Als trainer kan ik mijn eigen trainingen inplannen.'])]

    public function mount()
    {
        $this->form->fill([
            'date' => now()->format('Y-m-d'), // Standaard de dag van vandaag
            'startTime' => Carbon::now()->addHours(3)->format('H:i'), // Uur en minuut van nu
            'endTime' => Carbon::now()->addHours(5)->format('H:i'), // Uur en minuut van nu + 2 uur
        ]);

    }

    public function resetValues()
    {
        $today = Carbon::today()->format('Y-m-d');
        $formattedDate = Carbon::createFromFormat('Y-m-d', $today)->format('d/m/Y');

        $trainingDay = TrainingDay::firstOrCreate(['date' => $formattedDate]);

        $this->form->fill([
            'id' => null,
            'training_day_id' => $trainingDay->id,
            'training_type_id' => null,
            'user_id' => null,
            'startTime' => Carbon::now()->addHours(3)->format('H:i'), // Uur en minuut van nu
            'endTime' => Carbon::now()->addHours(5)->format('H:i'), // Uur en minuut van nu + 2 uur
            'date' => $today,
        ]);
        $this->resetErrorBag();
    }

    // Dit nog goed bekijken speciale code, waarschijnlijk herschrijven
    public function getFormIsValidProperty(): bool
    {
        return $this->form->date &&
            $this->form->startTime &&
            $this->form->endTime &&
            $this->form->user_id;
    }



    public function editTraining(Training $training)
    {
        $this->resetValues();
        $training->load('trainingDay');

        // Controleer of de datum bestaat en converteer deze
        $date = optional($training->trainingDay)->date;
        $parsedDate = Carbon::createFromFormat('d/m/Y', $date)->format('Y-m-d');
        // Anders vult de form niet volledig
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

    public function updateTraining(Training $training): void
    {
        $success = $this->form->update($training);
        $this->showModal = false;


        $this->resetValues();

        if (!$success) {
            $this->dispatch('swal:toast', [
                'text' => 'De eindtijd moet later zijn dan de starttijd.',
                'background' => 'danger',
                'icon' => 'error'
            ]);
            return;
        }

        $this->swalToast("The training on has been updated",
            'info', [
                'icon' => 'success'
            ]);
    }

    public function createTraining(): void
    {
        if (!$this->formIsValid) {
            $this->dispatch('swal:toast', [
                'text' => 'Gelieve alle verplichte velden correct in te vullen.',
                'background' => 'warning',
                'icon' => 'error'
            ]);
            return;
        }

        $success = $this->form->create();
        $formattedDate = Carbon::createFromFormat('Y-m-d', $this->form->date)->format('d/m/Y');

        $this->resetValues();

        if (!$success) {
            $this->dispatch('swal:toast', [
                'text' => 'De eindtijd moet later zijn dan de starttijd.',
                'background' => 'danger',
                'icon' => 'error'
            ]);
            return;
        }

        $this->swalToast("A training on <b><i>{$formattedDate}</i></b> has been created at <b><i>{$this->form->startTime}</i></b> until <b><i>{$this->form->endTime}</i></b>",
            'info', [
                'icon' => 'success'
            ]);

    }


    // Delete the training
    public function deleteTraining(Training $training): void
    {
        $training->delete();
        $this->showModal = false;
        $this->resetValues();

        $this->swalToast("The training has been deleted",
            'error', [
                'icon' => 'error'
            ]);


    }

    public function render()
    {
        $trainings = Training::with('user')
            ->join('training_days', 'trainings.training_day_id', '=', 'training_days.id')
            ->orderBy('training_days.date', $this->sortOrder)
            ->orderBy('trainings.startTime', $this->sortOrder)
            ->orderBy('trainings.endTime', $this->sortOrder)
            ->select('trainings.*') // Ensure only training columns are selected
            ->get();

        $trainers = User::where('type_id', 3)->get();

//        $unique_trainings = $trainings->unique('user_id');  // Unieke trainers

        return view('livewire.admin.training-booking', compact('trainings', 'trainers'));
    }
}

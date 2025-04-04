<?php

namespace App\Livewire\Forms;

use App\Models\Training;
use App\Models\TrainingDay;
use App\Models\TrainingType;
use App\Models\User;
use App\Traits\SweetAlertTrait;
use Carbon\Carbon;
use Livewire\Attributes\Validate;
use Livewire\Form;

class TrainingForm extends Form
{
    use SweetAlertTrait;

    public $id = null;

    #[Validate('required')]
    public $training_day_id = null;

    #[Validate('required|exists:training_types,id')]
    public $training_type_id = null;

    #[Validate('required|exists:users,id')]
    public $user_id = null;

    #[Validate('required|date_format:H:i')]
    public $startTime = null;

    #[Validate('required|date_format:H:i|after:startTime')]
    public $endTime = null;

    #[Validate('required|date_format:d-m-Y')]
    public $date = null;

    // Optimalisatie nodig
    public function create(): bool
    {
        // Training type bepalen op basis van user_id
        $this->training_type_id = ($this->user_id === 1) ? 2 : 1;

        // Datum formatteren
        $formattedDate = Carbon::createFromFormat('Y-m-d', $this->date)->format('d/m/Y');

        // Bestaat de dag al?
        $existingDay = TrainingDay::where('date', $formattedDate)->first();

        if ($existingDay) {
            $this->training_day_id = $existingDay->id;

            // Check op overlappingen met bestaande trainingen op deze dag
            $overlap = Training::where('training_day_id', $this->training_day_id)
                ->where(function ($query) {
                    $query->whereBetween('startTime', [$this->startTime, $this->endTime])
                        ->orWhereBetween('endTime', [$this->startTime, $this->endTime])
                        ->orWhere(function ($query) {
                            $query->where('startTime', '<=', $this->startTime)
                                ->where('endTime', '>=', $this->endTime);
                        });
                })->exists();

            if ($overlap) {
                // Er is een overlapping, dus training mag niet worden aangemaakt
                return false;
            }
        } else {
            // Maak nieuwe training_day aan
            $newDay = TrainingDay::create(['date' => $formattedDate]);
            $this->training_day_id = $newDay->id;
        }

        // Training aanmaken
        Training::create([
            'training_day_id' => $this->training_day_id,
            'training_type_id' => $this->training_type_id,
            'user_id' => $this->user_id,
            'startTime' => $this->startTime,
            'endTime' => $this->endTime,
        ]);

        return true;
    }




    public function update(Training $training): bool
    {
        // Zorg dat beide tijden correct geïnterpreteerd worden als Carbon-objecten
        $start = Carbon::createFromFormat('H:i', $this->startTime);
        $end = Carbon::createFromFormat('H:i', $this->endTime);

        // Valideer dat eindtijd na starttijd ligt
        if ($end->lessThanOrEqualTo($start)) {
            return false;
        }


        $formattedDate = Carbon::createFromFormat('Y-m-d', $this->date)->format('d/m/Y');


        // Update de datum in de gekoppelde tabel
        $training->trainingDay->update([
            'date' => $formattedDate,
        ]);

        // Update de Training zelf
        $training->update([
            'training_day_id' => $this->training_day_id,
            'training_type_id' => $this->training_type_id,
            'user_id' => $this->user_id,
            'startTime' => $this->startTime,
            'endTime' => $this->endTime,
        ]);
        return true;

    }
}

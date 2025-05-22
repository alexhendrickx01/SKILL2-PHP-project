<?php
// Alex Hendrickx - r0892196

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
        $this->training_type_id = ($this->user_id === 1) ? 2 : 1;

        $trainingDay = TrainingDay::firstOrCreate(['date' => $this->date]);
        $this->training_day_id = $trainingDay->id;

        $overlap = Training::where('training_day_id', $this->training_day_id)
            ->where(function ($query) {
                $query->whereBetween('startTime', [$this->startTime, $this->endTime])
                    ->orWhereBetween('endTime', [$this->startTime, $this->endTime])
                    ->orWhere(function ($query) {
                        $query->where('startTime', '<=', $this->startTime)
                            ->where('endTime', '>=', $this->endTime);
                    });
            })->exists();

        if ($overlap) return false;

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
        $start = Carbon::createFromFormat('H:i', $this->startTime);
        $end = Carbon::createFromFormat('H:i', $this->endTime);

        if ($end->lte($start)) return false;

        $training->trainingDay->update(['date' => $this->date]);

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

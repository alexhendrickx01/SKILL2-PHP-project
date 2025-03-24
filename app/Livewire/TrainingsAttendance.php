<?php

namespace App\Livewire;

use App\Models\Training;
use App\Models\TrainingAttendance;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;
class TrainingsAttendance extends Component
{
    #[Validate('required | max:200')]
    public $comments = [];

    public function mount()
    {
        // Lege array klaarzetten
        $this->comments = [];

        if (!auth()->check()) {
            abort(403, 'Je moet ingelogd zijn om deze pagina te bekijken.');
        }
    }

    public function toggleAttendance($trainingDayId, $userId, $trainingTypeId)
    {
        $attendance = TrainingAttendance::where([
            'training_day_id' => $trainingDayId,
            'user_id' => $userId,
            'training_type_id' => $trainingTypeId,
        ])->first();

        if (!$attendance) {
            TrainingAttendance::create([
                'training_day_id' => $trainingDayId,
                'user_id' => $userId,
                'training_type_id' => $trainingTypeId,
                'comment' => null,
            ]);
        } else {
            $attendance->delete();
        }

    }
    public function loadComments()
    {
        $attendances = TrainingAttendance::where('user_id', auth()->id())->get();

        foreach ($attendances as $attendance) {
            $key = "{$attendance->training_day_id}_{$attendance->training_type_id}";
            $this->comments[$key] = $attendance->comment ?? '';
        }
    }

    public function saveComment($trainingDayId, $trainingTypeId)
    {

        $this->validate([
            'comments' => 'required',
        ]);

        $this->comments = array_map('trim', $this->comments);
        $key = "{$trainingDayId}_{$trainingTypeId}";

        TrainingAttendance::where([
            'training_day_id' => $trainingDayId,
            'user_id' => auth()->id(),
            'training_type_id' => $trainingTypeId,
        ])->update(['comment' => $this->comments[$key] ?? '']);

        $this->resetValues();
    }

    public function resetValues()
    {
        $this->reset(['comments']);
        $this->resetErrorBag();
    }

    #[Layout('layouts.ttc-westel-layout', ['title' => 'Training aanwezigheid'])]
    public function render()
    {
        $trainings = Training::with(  'trainingDay', 'trainingType', 'users', 'trainingAttendances')->get();
        $attendances = TrainingAttendance::with('user')->get()->sortByDesc(function ($attendance) {
            return $attendance->user_id === auth()->id();
        });
        return view('livewire.trainings-attendance', compact('trainings', 'attendances'));
    }
}

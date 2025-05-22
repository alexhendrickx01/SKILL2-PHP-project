<?php

namespace App\Livewire;

use App\Models\Training;
use App\Models\TrainingAttendance;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;
use function Laravel\Prompts\table;

#[Layout('layouts.ttc-westel-layout', ['developer' => 'Ömer Ünlü - R0983508','title' => 'Aanwezigheid trainingen'])]
class TrainingsAttendance extends Component
{
    public $comment= [];

    public function toggleAttendance($trainingDayId, $userId, $trainingTypeId)
    {
       $attendance = TrainingAttendance::query()
            ->where('training_day_id', $trainingDayId)
            ->where('user_id', $userId)
            ->where('training_type_id', $trainingTypeId)
            ->value('attendance');

        //Dit moet nog verandert worden
        if ($attendance == null) {
            TrainingAttendance::firstOrCreate(
                [
                    'training_day_id' => $trainingDayId,
                    'user_id' => $userId,
                    'training_type_id' => $trainingTypeId,
                ],
                ['attendance' => 1]
            );
        }
        if ($attendance == 1) {
            DB::table('training_attendances')
                ->where('training_day_id', $trainingDayId)
                ->where('user_id', $userId)
                ->where('training_type_id', $trainingTypeId)
                ->update(['attendance' => 0,
                    'comment' => null]);
        }
        elseif ($attendance == 0) {
            DB::table('training_attendances')
                ->where('training_day_id', $trainingDayId)
                ->where('user_id', $userId)
                ->where('training_type_id', $trainingTypeId)
                ->update(['attendance' => 1]);
        }
    }

    public function saveComment($trainingDayId, $trainingTypeId)
    {
        $key = "{$trainingDayId}_{$trainingTypeId}";
        $this->validate([
            "comment.$key" => 'nullable|string|max:500',
        ]);

        DB::table('training_attendances')
            ->where('training_day_id', $trainingDayId)
            ->where('user_id', auth()->id())
            ->where('training_type_id', $trainingTypeId)
            ->update(['comment' => trim($this->comment[$key])]);

        unset($this->comment[$key]);
    }


    public function isAttendanceMatch($training, $attendance)
    {
        return $training->training_day_id == $attendance->training_day_id &&
            $training->training_type_id == $attendance->training_type_id &&
            $attendance->attendance == 1;
    }


    public function resetValues()
    {
        $this->reset(['comment']);
        $this->resetErrorBag();
    }

    public function render()
    {
        $trainings = Training::with(  'trainingDay', 'trainingType', 'user', 'trainingAttendances')->get();
        $attendances = TrainingAttendance::with('user')->get()->sortByDesc(fn($a) => $a->user_id === auth()->id());
        return view('livewire.trainings-attendance', compact('trainings', 'attendances'));
    }
}

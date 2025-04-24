<?php

namespace App\Livewire;

use App\Models\Training;
use Carbon\Carbon;
use Livewire\Component;

class WeekPlanning extends Component
{
    public $startDate;
    public $endDate;
    public $currentWeek = [];
    public $weekOffset = 0;

    public function mount()
    {
        $this->loadWeekData();
    }

    public function previousWeek()
    {
        $this->weekOffset--;
        $this->loadWeekData();
    }

    public function nextWeek()
    {
        $this->weekOffset++;
        $this->loadWeekData();
    }

    public function loadWeekData()
    {
        // Bepaal start- en einddatum van de week
        $this->startDate = Carbon::now()->startOfWeek()->addWeeks($this->weekOffset);
        $this->endDate = Carbon::now()->endOfWeek()->addWeeks($this->weekOffset);

        $this->currentWeek = [];

        // Creëer een array voor elke dag van de week
        for ($day = 0; $day < 7; $day++) {
            $date = $this->startDate->copy()->addDays($day);
            $formattedDate = $date->format('d/m');
            $dayName = $this->getDutchDayName($date->dayOfWeek);

            // Zoek trainingen voor deze dag
            $training = Training::whereDate('date', $date->format('Y-m-d'))->first();

            $trainingType = 'Geen Training';
            if ($training) {
                $trainingType = $training->training_type_id == 1 ? 'Geleide Training' : 'Vrije Training';
            }

            $this->currentWeek[] = [
                'datum' => $formattedDate,
                'dag' => $dayName,
                'training' => $trainingType,
            ];
        }
    }

    private function getDutchDayName($dayOfWeek)
    {
        $days = [
            0 => 'Zondag',
            1 => 'Maandag',
            2 => 'Dinsdag',
            3 => 'Woensdag',
            4 => 'Donderdag',
            5 => 'Vrijdag',
            6 => 'Zaterdag',
        ];

        return $days[$dayOfWeek];
    }

    public function render()
    {
        return view('livewire.week-planning');
    }
}

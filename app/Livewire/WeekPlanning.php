<?php
//Senne Fabri - R0987051
namespace App\Livewire;

use App\Models\Training;
use App\Models\TrainingDay;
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

        // Haal alle TrainingDay IDs voor deze week op
        $trainingDays = TrainingDay::whereBetween('date', [
            $this->startDate->format('Y-m-d 00:00:00'),
            $this->endDate->format('Y-m-d 23:59:59')
        ])->get();

        // Maak een lookup tabel voor trainingen per datum
        $trainingsByDate = [];
        foreach ($trainingDays as $trainingDay) {
            $dateKey = Carbon::parse($trainingDay->date)->format('Y-m-d');

            // Haal de trainingen op voor deze training day
            $trainings = Training::where('training_day_id', $trainingDay->id)->get();

            if ($trainings->isNotEmpty()) {
                $trainingsByDate[$dateKey] = $trainings;
            }
        }

        $this->currentWeek = [];

        // Creëer een array voor elke dag van de week
        for ($day = 0; $day < 7; $day++) {
            $date = $this->startDate->copy()->addDays($day);
            $formattedDate = $date->format('d/m');
            $dayName = $this->getDutchDayName($date->dayOfWeek);
            $dateKey = $date->format('Y-m-d');

            // Bepaal de trainingstype op basis van beschikbare trainingen
            $trainingType = 'Geen Training';
            $trainingId = null;
            $trainingTime = null;

            if (isset($trainingsByDate[$dateKey]) && $trainingsByDate[$dateKey]->isNotEmpty()) {
                $firstTraining = $trainingsByDate[$dateKey]->first();
                $trainingType = $firstTraining->training_type_id == 1 ? 'Geleide Training' : 'Vrije Training';
                $trainingId = $firstTraining->id;

                // Als er een tijd beschikbaar is in de trainingDay, gebruik die
                $trainingDayId = $firstTraining->training_day_id;
                $trainingDay = TrainingDay::find($trainingDayId);
                if ($trainingDay && $trainingDay->time) {
                    $trainingTime = Carbon::parse($trainingDay->time)->format('H:i');
                }
            }

            $this->currentWeek[] = [
                'datum' => $formattedDate,
                'dag' => $dayName,
                'training' => $trainingType,
                'training_id' => $trainingId,
                'tijd' => $trainingTime,
                'volledige_datum' => $dateKey,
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

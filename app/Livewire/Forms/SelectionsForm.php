<?php

namespace App\Livewire\Forms;

use App\Models\PlayWeekTeam;
use Carbon\Carbon;
use Livewire\Form;

class SelectionsForm extends Form
{
    public $selectedDate;
    public $currentMonth;
    public $currentYear;
    public $matchDates = []; // Will store dates that have matches

    // geeft de huidige datum
    public function mount(): void
    {
        // Set default values to current month/year
        $this->selectedDate = now()->format('Y-m-d');
        $this->currentMonth = now()->format('m');
        $this->currentYear = now()->format('Y');

        $this->loadMatchDates();
    }

    // loads the match dates from the database to show them as red dots on the calendar
    public function loadMatchDates(): void
    {
        $this->matchDates = PlayWeekTeam::whereMonth('play_day', $this->currentMonth)
            ->whereYear('play_day', $this->currentYear)
            ->pluck('play_day')
            ->map(fn($date) => date('Y-m-d', strtotime($date)))
            ->toArray();
    }

    // gets the next month
    public function nextMonth(): void
    {
        $date = Carbon::createFromFormat('Y-m', "$this->currentYear-$this->currentMonth");
        $date->modify('+1 month');

        $this->currentMonth = $date->format('m');
        $this->currentYear = $date->format('Y');

        $this->loadMatchDates();
    }

    // gets the previous month
    public function previousMonth(): void
    {
        $date = Carbon::createFromFormat('Y-m', "$this->currentYear-$this->currentMonth");
        $date->modify('-1 month');

        $this->currentMonth = $date->format('m');
        $this->currentYear = $date->format('Y');

        $this->loadMatchDates();
    }

    // uses selectDate to navigate to the ploeg-opstelling page
    public function navigateToTeamGeneration($date)
    {
        //checking if there is a match on the selected date
        $hasMatch = PlayWeekTeam::whereDate('play_day', $date)
            ->exists();

        if ($hasMatch) {
            // This method will handle the double click event
            // Redirect to the ploeg-opstelling page for the selected date
            return redirect()->route('trainer.selectie.ploeg-opstelling', ['date' => $date]);
        } else {
            return ['error' => 'Geen wedstrijden op deze datum'];
        }
    }
}

<?php

namespace App\Livewire\Forms;

use App\Models\Selection;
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

    public function loadMatchDates(): void
    {
        // This would be replaced with your actual database query
        // Example: get all dates from the current month that have matches
        // $this->matchDates = Selection::whereMonth('match_date', $this->currentMonth)
        //                    ->whereYear('match_date', $this->currentYear)
        //                    ->pluck('match_date')
        //                    ->map(fn($date) => date('Y-m-d', strtotime($date)))
        //                    ->toArray();

        // For demo, let's add some sample dates
        $this->matchDates = [
            date('Y-m-d', strtotime($this->currentYear . '-' . $this->currentMonth . '-03')),
            date('Y-m-d', strtotime($this->currentYear . '-' . $this->currentMonth . '-17')),
            date('Y-m-d', strtotime($this->currentYear . '-' . $this->currentMonth . '-18')),
        ];
    }

    public function nextMonth(): void
    {
        $date = \DateTime::createFromFormat('Y-m', "$this->currentYear-$this->currentMonth");
        $date->modify('+1 month');

        $this->currentMonth = $date->format('m');
        $this->currentYear = $date->format('Y');

        $this->loadMatchDates();
    }

    public function previousMonth(): void
    {
        $date = \DateTime::createFromFormat('Y-m', "$this->currentYear-$this->currentMonth");
        $date->modify('-1 month');

        $this->currentMonth = $date->format('m');
        $this->currentYear = $date->format('Y');

        $this->loadMatchDates();
    }

    public function selectDate($date): void
    {
        $this->selectedDate = $date;
        $this->dispatch('dateSelected', date: $date);
    }

    public function navigateToTeamGeneration($date)
    {
        // This method will handle the double-click event
        // Redirect to the ploeg-opstelling page for the selected date
        return redirect()->route('selectie.ploeg-opstelling', ['date' => $date]);
    }

}

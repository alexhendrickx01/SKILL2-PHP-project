<?php

namespace App\Livewire;

use App\Traits\SweetAlertTrait;
use Carbon\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Component;
use App\Livewire\Forms\SelectionsForm;


#[Layout('layouts.ttc-westel-layout', ['developer' => 'Brent Paessens - R0888481','title' => 'Ploegopstelling beheren'])]
class Selections extends Component
{
    use sweetAlertTrait;

    public  SelectionsForm $form;

    public function mount(): void
    {
        $this->form ->mount();
    }

    //calling method to get the next month
    public function nextMonth(): void
    {
        $this->form->nextMonth();
    }

    //calling method to get the previous month
    public function previousMonth(): void
    {
        $this->form->previousMonth();
    }

    //calling method to get the selected date
    public function selectDate($date): void
    {
        $this->form->selectedDate = $date;
    }

    //calling method to use the selected date to navigate to ploeg-opstelling page
    public  function navigateToTeamGeneration($date)
    {
        $result = $this->form->navigateToTeamGeneration($date);

        // Check the result from the form method
        if (is_array($result)) {
            // If the result contains an error message
            if (isset($result['error'])) {
                // Display a warning toast notification to the user
                $this->swalToast($result['error'], 'warning', [
                    'icon' => 'warning'
                ]);
                // Stop further processing and return nothing
                return null;
            }
        }
        // If there was no error, continue with the original result
        return $result;
    }

    public function render()
    {
        $date = Carbon::createFromFormat('Y-m', "{$this->form->currentYear}-{$this->form->currentMonth}");

        // Get the first day of the month
        $firstDayOfMonth = $date->copy()->startOfMonth();
        $firstDayIndex = $firstDayOfMonth->dayOfWeek; // 0 (Sun) to 6 (Sat)

        // Adjust for your week starting with Sunday (Zo)
        $firstDayIndex = $firstDayIndex % 7; // 0 (Mon) to 6 (Sun)

        // Get previous month's days to fill the calendar
        $prevMonth = $firstDayOfMonth->copy()->subMonth();
        $daysInPrevMonth = $prevMonth->daysInMonth;

        // Calculate days of previous month to show
        $prevMonthDays = [];
        for ($i = 0; $i < $firstDayIndex; $i++) {
            $prevMonthDays[] = $daysInPrevMonth - $firstDayIndex + $i + 1;
        }

        // Current month days
        $daysInMonth = $date->daysInMonth;

        // Next month days to fill the calendar
        $totalCells = ceil(($daysInMonth + $firstDayIndex) / 7) * 7;
        $nextMonthDays = $totalCells - $daysInMonth - $firstDayIndex;

        return view('livewire.selections', [
            'monthName' => $date->locale('nl')->translatedFormat('F Y'),
            'prevMonthDays' => $prevMonthDays,
            'daysInMonth' => $daysInMonth,
            'nextMonthDays' => $nextMonthDays,
            'firstDayIndex' => $firstDayIndex,
            'currentDay' => Carbon::now()->day,
            'currentMonth' => Carbon::now()->month == $this->form->currentMonth && Carbon::now()->year == $this->form->currentYear,
            'matchDates' => $this->form->matchDates,
            'selectedDate' => $this->form->selectedDate,
        ]);
    }
}

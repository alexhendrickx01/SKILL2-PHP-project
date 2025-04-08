<?php

namespace App\Livewire;

use App\Traits\SweetAlertTrait;
use Livewire\Attributes\Layout;
use Livewire\Component;
use App\Livewire\Forms\SelectionsForm;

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


    #[Layout('layouts.ttc-westel-layout')]
    public function render()
    {
        $date = \DateTime::createFromFormat('Y-m', "{$this->form->currentYear}-{$this->form->currentMonth}");

        // Get the first day of the month
        $firstDayOfMonth = clone $date;
        $firstDayOfMonth->modify('first day of this month');
        $firstDayIndex = (int)$firstDayOfMonth->format('N'); // 1 (Mon) to 7 (Sun)

        // Adjust for your week starting with Sunday (Zo)
        $firstDayIndex = $firstDayIndex % 7; // 0 (Mon) to 6 (Sun)

        // Get previous month's days to fill the calendar
        $prevMonth = clone $firstDayOfMonth;
        $prevMonth->modify('-1 month');
        $daysInPrevMonth = (int)$prevMonth->format('t');

        // Calculate days of previous month to show
        $prevMonthDays = [];
        for ($i = 0; $i < $firstDayIndex; $i++) {
            $prevMonthDays[] = $daysInPrevMonth - $firstDayIndex + $i + 1;
        }

        // Current month days
        $daysInMonth = (int)$date->format('t');

        // Next month days to fill the calendar
        $totalCells = ceil(($daysInMonth + $firstDayIndex) / 7) * 7;
        $nextMonthDays = $totalCells - $daysInMonth - $firstDayIndex;


        return view('livewire.selections', [
            'monthName' => $date->format('F Y'),
            'prevMonthDays' => $prevMonthDays,
            'daysInMonth' => $daysInMonth,
            'nextMonthDays' => $nextMonthDays,
            'firstDayIndex' => $firstDayIndex,
            'currentDay' => date('j'),
            'currentMonth' => date('m') == $this->form->currentMonth && date('Y') == $this->form->currentYear,
            'matchDates' => $this->form->matchDates,
            'selectedDate' => $this->form->selectedDate,
        ]);
    }
}

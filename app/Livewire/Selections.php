<?php

namespace App\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Component;
use App\Models\Selection;
use App\Livewire\Forms\SelectionsForm;

class Selections extends Component
{
    public  SelectionsForm $form;

    public function mount()
    {
        $this->form ->mount();
    }

    public function nextMonth()
    {
        $this->form->nextMonth();
    }

    public function previousMonth()
    {
        $this->form->previousMonth();
    }

    public function selectDate($date)
    {
        $this->form->selectedDate = $date;
    }

    public  function navigateToTeamGeneration($date)
    {
        return $this->form->navigateToTeamGeneration($date);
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

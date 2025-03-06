<?php

namespace App\Livewire\Admin;

use App\Models\Ranking;
use App\Models\SeasonRegistration;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class Registrations extends Component
{
    use WithPagination;

    // public properties
    public $perPage = 10;
    public $sortColumn = 'name';
    public $sortOrder = 'asc';

    #[Layout('layouts.ttc-westel-layout')]
    public function render()
    {
        $rankings = Ranking::query()
            ->orderBy($this->sortColumn, $this->sortOrder)
            ->get();

        $registrations = SeasonRegistration::query()
            ->orderBy($this->sortColumn, $this->sortOrder)
            ->get();
        return view('livewire.admin.registrations', compact('rankings', 'registrations'));
    }
}

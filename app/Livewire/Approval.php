<?php

namespace App\Livewire;

use App\Models\SeasonRegistration;
use App\Models\Season;
use App\Models\SeasonType;
use Livewire\Component;
use Livewire\WithPagination;

class Approval extends Component
{
    use WithPagination;

    public $registrations;
    public $perPage = 10; // Aantal per pagina
    public $activeSeason;

    public function mount()
    {
        // Haal het actieve seizoen op
        $this->activeSeason = Season::where('active', 1)->first();

        if ($this->activeSeason) {
            // Haal alle inschrijvingen van het actieve seizoen op, gesorteerd per type
            $this->registrations = SeasonRegistration::where('season_id', $this->activeSeason->id)
                ->with(['user', 'seasonType']) // Zorg dat de relaties bestaan!
                ->orderBy('season_type_id')
                ->paginate($this->perPage);
        } else {
            $this->registrations = collect(); // Lege collectie als er geen seizoen is
        }
    }

    public function togglePayment($id)
    {
        $registration = SeasonRegistration::find($id);
        if ($registration) {
            $registration->payment_date = $registration->payment_date ? null : now();
            $registration->save();
        }
    }

    public function toggleApproval($id)
    {
        $registration = SeasonRegistration::find($id);
        if ($registration) {
            $registration->approval_date = $registration->approval_date ? null : now();
            $registration->save();
        }
    }

    public function render()
    {
        return view('livewire.approval', [
            'registrations' => $this->registrations,
        ]);
    }
}

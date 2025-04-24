<?php

namespace App\Livewire;

use App\Models\SeasonRegistration;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;
use App\Models\Season;
use App\Models\SeasonType;
use App\Models\Price;
use Livewire\WithPagination;

class Registration extends Component
{
    use WithPagination;
    public $selectedType;
    public $type;
    public $remarks = '';
    public $perPage = 5;

    public $alreadyRegistered;

    public function mount()
    {
        $this->alreadyRegistered = SeasonRegistration::where('user_id', auth()->id())
            ->whereHas('season', function ($query) {
                $query->where('active', true);
            })
            ->exists();
    }


    public function updated($property, $value)
    {
        if (in_array($property, ['perPage', 'amount']))
            $this->resetPage();
    }

    public function register()
    {
        $activeSeason = Season::where('active', 1)->first();
        if (!$activeSeason) {
            $this->dispatch('alert', 'Geen actief seizoen gevonden!');
            return;
        }

        $existingRegistration = SeasonRegistration::where([
            'user_id' => Auth::id(),
            'season_id' => $activeSeason->id
        ])->exists();

        if ($existingRegistration) {
            $this->dispatch('alert', 'U bent al ingeschreven voor dit seizoen!');
            return;
        }

        $query = SeasonRegistration::query();
        $query->insert([
            'user_id' => Auth::id(),
            'season_id' => $activeSeason->id,
            'season_type_id' => $this->type,
            'description' => $this->remarks,
            'registration_date' => now(),
        ]);

        $this->alreadyRegistered = true;

        $this->dispatch('swal:toast', [
            'background' => 'success',
            'html' => "De seizoensinschrijving is geslaagd",
        ]);

        $this->dispatch('close-season-panels');

        $this->reset(['type', 'remarks']);
        $this->resetPage();
    }


    #[Layout("layouts.ttc-westel-layout")]
    public function render()
    {
        $seasonTypes = SeasonType::all();
        $activeSeason = Season::where('active', 1)->first();
        $activeSeasonId = $activeSeason ? $activeSeason->id : null;
        $prices = Price::where('seasonId', $activeSeasonId)->get()->keyBy('season_type_id');

        $seasons = Season::with('seasonregistrations')->orderBy('year', 'desc')->paginate($this->perPage);

        return view('livewire.registration', [
            'seasons' => $seasons,
            'seasonTypes' => $seasonTypes,
            'prices' => $prices,
        ]);
    }

}



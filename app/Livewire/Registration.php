<?php

namespace App\Livewire;

use App\Models\SeasonRegistration;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;
use App\Models\Season;
use App\Models\SeasonType;
use App\Models\Price;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Mail;
use Illuminate\Mail\Mailables\Address;
use App\Mail\RegisterMail;

#[Layout('layouts.ttc-westel-layout', ['developer' => 'Youssouf Nait Salah - R1011105','title' => 'Inschrijven'])]
class Registration extends Component
{
    // Youssouf Nait Salah - r1011105
    use WithPagination;

    #[Validate('required')]
    public $type;
    public $remarks = '';
    public $perPage = 5;

    public $alreadyRegisteredSeasons = [];

    public function mount()
    {
        $this->alreadyRegisteredSeasons = SeasonRegistration::where('user_id', auth()->id())
            ->pluck('season_id')
            ->toArray();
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

        $user = auth()->user();
        $type = SeasonType::find($this->type);
        // send email
        $template = new RegisterMail([
            'fromName' => 'TTC Westel',
            'fromEmail' => 'ttcwestel@example.com',
            'subject' => 'Registratie nieuw seizoen - TTC Westel',
            'name' => $user->name,
            'email' => $user->email,
            'remarks' => $this->remarks,
            'season' => $activeSeason,
            'type' => $type
        ]);
        $to = new Address($user->email, $user->name);
        Mail::to($to)
            ->send($template);

        $this->alreadyRegisteredSeasons[] = $activeSeason->id;

        $this->dispatch('swal:toast', [
            'background' => 'success',
            'html' => "De seizoensinschrijving is geslaagd",
        ]);

        $this->dispatch('close-season-panels');

        $this->reset(['type', 'remarks']);
        $this->resetPage();
    }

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



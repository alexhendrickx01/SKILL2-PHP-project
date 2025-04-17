<?php

namespace App\Livewire\Admin;

use App\Livewire\Forms\RegistrationForm;
use App\Models\Price;
use App\Models\Season;
use App\Models\SeasonRegistration;
use App\Models\SeasonType;
use App\Models\Type;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class Seizoenen extends Component

{
    use WithPagination;

    // public properties
    public $year;
    public $startDate;
    public $endDate;
    public $active;

    public $typeNaam;

    public $perPage = 10;
    public $sortColumn = 'startDate';
    public $sortOrder = 'desc';
    public RegistrationForm $form;
    public $seizoenen;
    public $seizoenstypes;
    public $prijzen;
    public $editingSeasonId;
    public $editingTypeId;

    public function mount()
    {
        $this->fetchData();
    }
    public function newRegistration()
    {
        $this->form->reset();
        $this->resetErrorBag();
    }

    public function newType()
    {
        $this->typeNaam = '';
        $this->resetErrorBag();
    }

    public function createSeason()
    {
        // Validatie van de invoer
        $validatedData = $this->validate([
            'year' => 'required|min:1|max:10000' . date('Y'),
            'startDate' => 'required|date',
            'endDate' => 'required|date',
            'active' => 'required|boolean',
        ]);

        // Nieuw seizoen aanmaken
        Season::create([
            'year' => $this->year,
            'active' => $this->active,
            'startDate' => $this->startDate,
            'endDate' => $this->endDate,
        ]);

        // Data opnieuw ophalen
        $this->fetchData();

        // Velden resetten
        $this->reset(['year', 'startDate', 'endDate', 'active']);

        // Succesbericht of andere acties
        session()->flash('message', 'Seizoen succesvol aangemaakt.');
    }

    public function createType()
    {
        // Validatie van de invoer
        $validatedData = $this->validate([
            'typeNaam' => 'required',
        ]);

        // Nieuw seizoen type aanmaken
        SeasonType::create([
            'name' => $this->typeNaam,
        ]);

        // Data opnieuw ophalen
        $this->fetchData();

        // Velden resetten
        $this->reset(['typeNaam']);

        // Succesbericht of andere acties
        session()->flash('message', 'Type succesvol aangemaakt.');
    }



    public function deleteSeason($seasonId)
    {
        // Zoek het seizoen op basis van het ID
        $season = Season::findOrFail($seasonId);

        $relatedCount = SeasonRegistration::where('season_id', $seasonId)->count();
        if ($relatedCount > 0) {
            // Als er gerelateerde registraties zijn, geef een foutmelding
            session()->flash('error', 'Dit seizoen kan niet worden verwijderd omdat er registraties aan zijn gekoppeld.');
            return;
        }

        // Verwijder het seizoen
        $season->delete();

        // Data opnieuw ophalen
        $this->fetchData();

        // Succesbericht
        session()->flash('message', 'Seizoen succesvol verwijderd.');
    }

    public function deleteType($typeId)
    {
        // Zoek het seizoenstype op basis van het ID
        $type = SeasonType::findOrFail($typeId);

        // Controleer op gerelateerde prijzen
        $relatedPricesCount = $type->prices()->count();
        if ($relatedPricesCount > 0) {
            session()->flash('error', 'Dit type kan niet worden verwijderd omdat er prijzen aan zijn gekoppeld.');
            return;
        }

        // Controleer op gerelateerde registraties
        $relatedRegistrationsCount = $type->season_registrations()->count();
        if ($relatedRegistrationsCount > 0) {
            session()->flash('error', 'Dit type kan niet worden verwijderd omdat er registraties aan zijn gekoppeld.');
            return;
        }

        // Verwijder het seizoenstype
        $type->delete();

        // Data opnieuw ophalen
        $this->fetchData();

        // Succesbericht
        session()->flash('message', 'Type succesvol verwijderd.');
    }

    public function editSeason($seasonId)
    {
        // Zoek het seizoen op basis van het ID
        $season = Season::findOrFail($seasonId);

        // Bewaar het ID van het seizoen dat we bewerken
        $this->editingSeasonId = $seasonId;

        // Vul de velden met de gegevens van het seizoen
        $this->year = $season->year;
        $this->startDate = $season->startDate;
        $this->endDate = $season->endDate;
        $this->active = $season->active;
    }

    public function updateSeason($seasonId)
    {
        // Validatie van de invoer
        $validatedData = $this->validate([
            'year' => 'required|min:1|max:10000',
            'startDate' => 'required|date',
            'endDate' => 'required|date',
            'active' => 'required|boolean',
        ]);

        // Zoek het seizoen op basis van het ID
        $season = Season::findOrFail($seasonId);

        // Update de gegevens
        $season->year = $this->year;
        $season->startDate = $this->startDate;
        $season->endDate = $this->endDate;
        $season->active = $this->active;
        $season->save();

        // Data opnieuw ophalen
        $this->fetchData();

        // Velden resetten
        $this->reset(['year', 'startDate', 'endDate', 'active']);

        // Succesbericht
        session()->flash('message', 'Seizoen succesvol bijgewerkt.');
    }

    public function editType($typeId)
    {
        // Zoek het seizoenstype op basis van het ID
        $type = SeasonType::findOrFail($typeId);

        // Bewaar het ID van het seizoenstype dat we bewerken
        $this->editingTypeId = $typeId;

        // Vul de velden met de gegevens van het seizoenstype
        $this->typeNaam = $type->name;
    }

    public function updateType($typeId)
    {
        // Validatie van de invoer
        $validatedData = $this->validate([
            'typeNaam' => 'required|min:1|max:10000',
        ]);

        // Zoek het seizoenstype op basis van het ID
        $type = SeasonType::findOrFail($typeId);

        // Update de gegevens
        $type->name = $this->typeNaam;
        $type->save();

        // Data opnieuw ophalen
        $this->fetchData();

        // Velden resetten
        $this->reset(['typeNaam']);

        // Succesbericht
        session()->flash('message', 'Type succesvol bijgewerkt.');
    }



    public function fetchData()
    {
        $this->seizoenen = Season::orderBy($this->sortColumn, $this->sortOrder)->get();
        $this->seizoenstypes = SeasonType::orderBy($this->sortColumn, $this->sortOrder)->get();
        $this->prijzen = Price::with(['seasonType', 'season'])->orderBy($this->sortColumn, $this->sortOrder)->get();
    }






    #[Layout("layouts.ttc-westel-layout")]
    public function render()
    {
        return view('livewire.admin.seizoenen');
    }
}

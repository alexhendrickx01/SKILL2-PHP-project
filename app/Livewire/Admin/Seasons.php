<?php
//Senne Fabri - R0987051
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

#[Layout('layouts.ttc-westel-layout', ['developer' => 'Senne Fabri - R0987051','title' => 'Seizoenen beheren'])]
class Seasons extends Component
{
    use WithPagination;

    // public properties
    public $year;
    public $startDate;
    public $endDate;
    public $active;

    public $typeName;

    public $perPage = 10;
    public $sortColumn = 'startDate';
    public $sortOrder = 'desc';
    public RegistrationForm $form;
    public $seasons;
    public $seasonTypes;
    public $prices;
    public $editingSeasonId;
    public $editingTypeId;

    public $seasonType;
    public $season;
    public $price;
    public $editingPriceId;

    public function mount()
    {
        $this->fetchData();
    }
    public function newRegistration()
    {
        $this->form->reset();
        $this->reset(['year', 'startDate', 'endDate']);
        $this->active = false; // Set default value to false
        $this->resetErrorBag();
    }

    public function newType()
    {
        $this->typeName = '';
        $this->resetErrorBag();
    }

    public function createSeason()
    {
        // Validatie van de invoer
        $validatedData = $this->validate([
            'year' => 'required|min:1|max:10000' . date('Y'),
            'startDate' => 'required|date',
            'endDate' => 'required|date',
            'active' => 'boolean',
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
            'typeName' => 'required',
        ]);

        // Nieuw seizoen type aanmaken
        SeasonType::create([
            'name' => $this->typeName,
        ]);

        // Data opnieuw ophalen
        $this->fetchData();

        // Velden resetten
        $this->reset(['typeName']);

        // Succesbericht of andere acties
        session()->flash('message', 'Type succesvol aangemaakt.');
    }

    public function newPrice()
    {
        $this->seasonType = '';
        $this->season = '';
        $this->price = '';
        $this->resetErrorBag();
    }

    public function createPrice()
    {
        // Validatie van de invoer
        $validatedData = $this->validate([
            'seasonType' => 'required|exists:season_types,id',
            'season' => 'required|exists:seasons,id',
            'price' => 'required|numeric|min:0',
        ]);

        // Nieuwe prijs aanmaken
        Price::create([
            'season_type_id' => $this->seasonType,
            'seasonId' => $this->season,
            'price' => $this->price,
        ]);

        // Data opnieuw ophalen
        $this->fetchData();

        // Velden resetten
        $this->reset(['seasonType', 'season', 'price']);

        // Succesbericht
        session()->flash('message', 'Prijs succesvol aangemaakt.');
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
        $this->active = (bool) $season->active; // Cast naar boolean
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
        $this->typeName = $type->name;
    }

    public function updateType($typeId)
    {
        // Validatie van de invoer
        $validatedData = $this->validate([
            'typeName' => 'required|min:1|max:10000',
        ]);

        // Zoek het seizoenstype op basis van het ID
        $type = SeasonType::findOrFail($typeId);

        // Update de gegevens
        $type->name = $this->typeName;
        $type->save();

        // Data opnieuw ophalen
        $this->fetchData();

        // Velden resetten
        $this->reset(['typeName']);

        // Succesbericht
        session()->flash('message', 'Type succesvol bijgewerkt.');
    }

    public function editPrice($priceId)
    {
        // Find the price record
        $price = Price::findOrFail($priceId);

        // Store the ID of the price we're editing
        $this->editingPriceId = $priceId;

        // Fill the fields with the price data
        $this->seasonType = $price->season_type_id;
        $this->season = $price->seasonId;
        $this->price = $price->price;
    }

// Add this method to update a price
    public function updatePrice($priceId)
    {
        // Validate the input
        $validatedData = $this->validate([
            'seasonType' => 'required|exists:season_types,id',
            'season' => 'required|exists:seasons,id',
            'price' => 'required|numeric|min:0',
        ]);

        // Find the price record
        $price = Price::findOrFail($priceId);

        // Update the data
        $price->season_type_id = $this->seasonType;
        $price->seasonId = $this->season;
        $price->price = $this->price;
        $price->save();

        // Refresh the data
        $this->fetchData();

        // Reset fields
        $this->reset(['seasonType', 'season', 'price', 'editingPriceId']);

        // Success message
        session()->flash('message', 'Prijs succesvol bijgewerkt.');
    }

// Add this method to delete a price
    public function deletePrice($priceId)
    {
        // Find the price record
        $price = Price::findOrFail($priceId);

        // Delete the price
        $price->delete();

        // Refresh the data
        $this->fetchData();

        // Success message
        session()->flash('message', 'Prijs succesvol verwijderd.');
    }

    public function fetchData()
    {
        $this->seasons = Season::orderBy($this->sortColumn, $this->sortOrder)->get();
        $this->seasonTypes = SeasonType::orderBy($this->sortColumn, $this->sortOrder)->get();
        $this->prices = Price::with(['seasonType', 'season'])->orderBy($this->sortColumn, $this->sortOrder)->get();
    }

    public function render()
    {
        return view('livewire.admin.seasons');
    }
}

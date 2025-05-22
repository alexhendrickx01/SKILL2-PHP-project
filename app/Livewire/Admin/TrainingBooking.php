<?php
// Alex Hendrickx - r0892196

namespace App\Livewire\Admin;

use App\Livewire\Forms\TrainingForm;
use App\Models\Training;
use App\Models\TrainingDay;
use App\Models\Type;
use App\Models\User;
use App\Traits\SweetAlertTrait;
use Carbon\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.ttc-westel-layout', ['developer' => 'Alex Hendrickx - R0892196','title' => 'Training inplannen'])]
class TrainingBooking extends Component
{
    use SweetAlertTrait;

    // sort properties
    public $sortColumn = 'name';
    public $sortOrder = 'asc';
    public $showModal = false;
    public $showHerhalingModal = false;
    public TrainingForm $form;

    public $currentTraining;

    // herhaling logica
    public $repeatEvery = 1;
    public $repeatType = 'week';
    public string $endType = 'nooit'; // default waarde
    public ?int $endAfterCount = null; // wordt enkel gebruikt als endType == 'na'




    #[Layout('layouts.ttc-westel-layout')]

    public function mount()
    {
        $this->form->fill([
            'date' => now()->format('Y-m-d'), // Standaard de dag van vandaag
            'startTime' => Carbon::now()->addHours(3)->format('H:i'), // Uur en minuut van nu
            'endTime' => Carbon::now()->addHours(5)->format('H:i'), // Uur en minuut van nu + 2 uur
        ]);

    }

    public function editRepeater()
    {
        $this->showHerhalingModal = true;
    }

    // Data cleanen, nogsteeds issues -> hulp nodig
    public function resetValues(): void
    {
        $today = now()->format('Y-m-d');
        $trainingDay = TrainingDay::firstOrCreate(['date' => $today]);

        $this->form->fill([
            'id' => null,
            'training_day_id' => $trainingDay->id,
            'training_type_id' => null,
            'user_id' => null,
            'startTime' => now()->addHours(3)->format('H:i'), // Uur en minuut van nu + 3 uur
            'endTime' => now()->addHours(5)->format('H:i'), // Uur en minuut van nu + 5 uur
            'date' => $today,
        ]);

        $this->resetErrorBag();
    }


    // Dit nog goed bekijken speciale code, waarschijnlijk herschrijven
    public function getFormIsValidProperty(): bool
    {
        return collect([
            $this->form->date,
            $this->form->startTime,
            $this->form->endTime,
            $this->form->user_id,
        ])->every(fn($value) => !empty($value));
    }


    public function editTraining(Training $training): void
    {
        $this->resetValues();

        $training->load('trainingDay');

        $this->form->fill([
            'id' => $training->id,
            'training_day_id' => $training->training_day_id,
            'training_type_id' => $training->training_type_id,
            'user_id' => $training->user_id,
            'startTime' => $training->startTime,
            'endTime' => $training->endTime,
            'date' => optional($training->trainingDay)->date,
        ]);

        $this->showModal = true;
    }

    public function updateTraining(Training $training): void
    {
        $success = $this->form->update($training);
        $this->showModal = false;


        $this->resetValues();

        if (!$success) {
            $this->dispatch('swal:toast', [
                'text' => 'De eindtijd moet later zijn dan de starttijd.',
                'background' => 'danger',
                'icon' => 'error'
            ]);
            return;
        }

        $this->swalToast("The training on has been updated",
            'info', [
                'icon' => 'success'
            ]);
    }

    // full create training code
    private function createRepeatedTrainings(): void
    {
        $startDate = Carbon::createFromFormat('Y-m-d', $this->form->date);
        $repeatEvery = (int) $this->repeatEvery;
        $overlaps = [];

        $repeatCount = $this->endType === 'na'
            ? min(5, max(1, (int) $this->endAfterCount))  // max 5 herhalingen, minimum 1
            : 5; // standaard 5 keer als 'nooit'

        // meerdere trainingen aanmaken
        for ($i = 0; $i < $repeatCount; $i++) {
            $this->form->date = $startDate->copy()->format('Y-m-d');
            $success = $this->form->create();

            // Controleer op overlappingen
            // worden opgeslagen hier zodat ze later kunnen getoond worden dat deze overlappingen zijn
            if (!$success) {
                $overlaps[] = [
                    'date' => $this->form->date,
                    'start_time' => $this->form->startTime,
                    'end_time' => $this->form->endTime,
                ];
            }

            switch ($this->repeatType) {
                case 'week':
                    $startDate->addWeeks($repeatEvery);
                    break;
                case 'maand':
                    $startDate->addMonths($repeatEvery);
                    break;
                case 'jaar':
                    $startDate->addYears($repeatEvery);
                    break;
            }
        }

        // Er zijn overlappingen gevonden deze worden getoond en niet in de database gezet
        if (count($overlaps) > 0) {
            $formattedOverlaps = collect($overlaps)->map(function ($o) {
                return "- {$o['date']}: {$o['start_time']}-{$o['end_time']}";
            })->implode('<br>');

            $this->dispatch('swal:toast', [
                'html' => "Volgende trainingen zijn niet toegevoegd wegens overlappingen:<br>{$formattedOverlaps}",
                'background' => 'warning',
                'icon' => 'error',
            ]);
        }

        // alles ging goed en er zijn geen overlappingen
        if (count($overlaps) === 0) {
            $this->swalToast("De trainingen werden succesvol toegevoegd", 'info', [
                'icon' => 'success'
            ]);
        }

        $this->showHerhalingModal = false;
    }

    public function createTraining(): void
    {
        if (!$this->formIsValid) {
            $this->dispatch('swal:toast', [
                'text' => 'Gelieve alle verplichte velden correct in te vullen.',
                'background' => 'warning',
                'icon' => 'error'
            ]);
            return;
        }

        // Als herhaling niet geselecteerd is, maak enkel één training aan
        if (!$this->showHerhalingModal) {
            $success = $this->form->create();

            if ($success) {
                $this->swalToast("De training werd succesvol toegevoegd", 'info', [
                    'icon' => 'success'
                ]);
            }
        } else {
            if ($this->endType === 'nooit') {
                $this->endType = 'na';
                $this->endAfterCount = 5;
            }

            $this->createRepeatedTrainings();

        }

        $this->resetValues();
    }


    // Delete the training
    public function deleteTraining(Training $training): void
    {
        $training->delete();
        $this->showModal = false;
        $this->resetValues();

        $this->swalToast("The training has been deleted",
            'error', [
                'icon' => 'success'
            ]);


    }

    public function render()
    {
        $trainings = Training::with(['user', 'trainingDay'])
            ->with('trainingDay:id,date')
            ->orderBy(TrainingDay::select('date')
                ->whereColumn('training_days.id', 'trainings.training_day_id'))
            ->orderBy('startTime')
            ->orderBy('endTime')
            ->get();

        $trainers = User::where('type_id', 4)->get();

        return view('livewire.admin.training-booking', compact('trainings', 'trainers'));
    }
}

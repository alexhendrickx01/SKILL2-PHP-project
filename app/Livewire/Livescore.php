<?php
//Asan Yousoupov R0915550
namespace App\Livewire;

use App\Models\Game;
use App\Models\PlayWeekTeam;
use App\Models\Selection;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\Attributes\Layout;

class Livescore extends Component
{
    // random
    public $showModal = false;
    public $modalView = 'info';  // 'info', 'view', 'input'
    public $selectedMatch;
    public $today;

    // Kalender
    public $opponentName;
    public $currentMonth;
    public $currentYear;
    public $selectedDate;
    public $daysInMonth = [];
    public $matchesByDate = [];
    public $nextMatch = [];

    // Scores ingeven
    public array $scores = [];
    public array $opponentMap = [];
    public $selectedPlayers = [];
    public $opponentPlayers = [];

    public function mount()
    {
        $this->currentMonth = now()->month;
        $this->currentYear = now()->year;
        $this->selectedDate = now()->toDateString();
        $this->loadCalendar();
        $this->nextMatch = PlayWeekTeam::with('opponent', 'team')
            ->whereDate('play_day', '>=', $this->selectedDate)
            ->orderBy('play_day')
            ->orderBy('play_hour')
            ->get();
    }

    // Modal
    public function openModal($matchId)
    {
        $this->selectedMatch = PlayWeekTeam::with('team', 'opponent')->find($matchId);
        $this->opponentPlayers = $this->selectedMatch->opponent->opponent_people()->get();
        if ($this->selectedMatch) {
            $this->selectedPlayers = Selection::with(['user.seasonRegistration.ranking'])
                ->where('team_id', $this->selectedMatch->team_id)
                ->where('play_week_id', $this->selectedMatch->play_week_id)
                ->get();
        } else {
            $this->selectedPlayers = collect();
        }

        $this->loadExistingScores();
        $this->showModal = true;
        $this->modalView = 'info';

    }

    public function closeModal()
    {
        $this->showModal = false;
    }


    // Kalender
    public function loadCalendar()
    {
        $this->generateCalendarDays();
        $this->loadMatches();
    }

    public function previousMonth()
    {
        $date = Carbon::create($this->currentYear, $this->currentMonth, 1)->subMonth();
        $this->currentMonth = $date->month;
        $this->currentYear = $date->year;
        $this->loadCalendar();
    }

    public function nextMonth()
    {
        $date = Carbon::create($this->currentYear, $this->currentMonth, 1)->addMonth();
        $this->currentMonth = $date->month;
        $this->currentYear = $date->year;
        $this->loadCalendar();
    }

    public function selectDate($date)
    {
        $this->selectedDate = $date;

        // Haal de wedstrijden op voor de geselecteerde dag
        $this->nextMatch = PlayWeekTeam::with('opponent', 'team')
            ->whereDate('play_day', $date)
            ->orderBy('play_hour')
            ->get();

        // Als er geen wedstrijden zijn op de geselecteerde dag, kijk naar de eerstvolgende dag
        if ($this->nextMatch->isEmpty()) {
            $nextMatchDay = PlayWeekTeam::with('opponent', 'team')
                ->whereDate('play_day', '>', $date)
                ->orderBy('play_day')
                ->orderBy('play_hour')
                ->first();

            if ($nextMatchDay) {
                $this->nextMatch = PlayWeekTeam::with('opponent', 'team')
                    ->whereDate('play_day', $nextMatchDay->play_day)
                    ->orderBy('play_hour')
                    ->get();
            }
        }
    }

    private function generateCalendarDays()
    {
        $start = Carbon::create($this->currentYear, $this->currentMonth, 1)->startOfWeek();
        $end = Carbon::create($this->currentYear, $this->currentMonth, 1)->endOfMonth()->endOfWeek();

        $days = [];
        while ($start <= $end) {
            $days[] = $start->copy();
            $start->addDay();
        }
        $this->daysInMonth = $days;
    }

    private function loadMatches()
    {
        $this->matchesByDate = [];
        $matches = PlayWeekTeam::with('opponent')
            ->whereMonth('play_day', $this->currentMonth)
            ->whereYear('play_day', $this->currentYear)
            ->get();

        foreach ($matches as $match) {
            $date = Carbon::parse($match->play_day)->toDateString();
            $this->matchesByDate[$date][] = $match;
        }
    }

    // scores ingeven
    public function saveScores()
    {
        foreach ($this->selectedPlayers as $index => $selection) {
            $selectionId = $selection->id;
            $homeScore = $this->scores[$selectionId]['home'] ?? null;
            $awayScore = $this->scores[$selectionId]['away'] ?? null;
            $opponentId = $this->opponentMap[$selectionId] ?? null;

            // Alleen verder als opponentId bestaat
            if (!$opponentId) {
                continue; // opponent_person_id is verplicht, sla anders over
            }

            if (!is_null($homeScore) && !is_null($awayScore)) {
                $existingGame = Game::where('selection_id', $selectionId)->first();

                if ($existingGame) {
                    // Update bestaande game, ook opponent_person_id mee updaten
                    $existingGame->update([
                        'home_score' => $homeScore,
                        'away_score' => $awayScore,
                        'opponent_person_id' => $opponentId,
                        'order' => $index + 1,
                    ]);
                } else {
                    // Maak nieuwe game aan met opponent_person_id
                    Game::create([
                        'selection_id' => $selectionId,
                        'opponent_person_id' => $opponentId,
                        'home_score' => $homeScore,
                        'away_score' => $awayScore,
                        'order' => $index + 1,
                    ]);
                }
            }
        }

        session()->flash('success', 'Games zijn opgeslagen!');
        $this->modalView = 'info';
    }

    public function openScoreView($matchId)
    {
        $this->selectedMatch = PlayWeekTeam::with('team', 'opponent')->find($matchId);

        if ($this->selectedMatch) {
            $this->selectedPlayers = Selection::with(['user.seasonRegistration.ranking'])
                ->where('team_id', $this->selectedMatch->team_id)
                ->where('play_week_id', $this->selectedMatch->play_week_id)
                ->get();
        } else {
            $this->selectedPlayers = collect();
        }

        $this->loadExistingScores();
        $this->modalView = 'view';
    }

    public function loadExistingScores()
    {
        foreach ($this->selectedPlayers as $selection) {
            $game = Game::where('selection_id', $selection->id)
                ->whereHas('selection', function ($query) use ($selection) {
                    $query->where('play_week_id', $selection->play_week_id);
                })
                ->first();

            if ($game) {
                $this->scores[$selection->id] = [
                    'home' => $game->home_score,
                    'away' => $game->away_score,
                    'opponent' => $game->opponent_person_id,
                ];
                $this->opponentMap[$selection->id] = $game->opponent_person_id;  // <-- hier toevoegen
            } else {
                // Optioneel: als er geen game is, vul je opponentMap met een default tegenstander
                if (!empty($this->opponentPlayers)) {
                    $this->opponentMap[$selection->id] = $this->opponentPlayers->first()->id;
                }
            }
        }
    }

    #[Layout('layouts.ttc-westel-layout')]
    public function render()
    {
        Carbon::setLocale('nl');
        $this->today = Carbon::now()->translatedFormat('j F');
        $games = Game::all();
        return view('livewire.livescore', compact('games'));
    }
}

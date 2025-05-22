<?php

namespace App\Livewire;

use App\Models\Game;
use App\Models\OpponentPerson;
use App\Models\PlayWeekTeam;
use App\Models\Selection;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('layouts.ttc-westel-layout', ['developer' => 'Asan Yousoupov - R0915550', 'title' => 'Thuis Matches Livescores ingeven'])]
class Livescore extends Component
{
    // random
    public $showModal = false;
    public $modalView = 'info';  // 'info', 'view', 'input'
    public $today;

    // Kalender
    public $currentMonth;
    public $currentYear;
    public $selectedDate;
    public $daysInMonth = [];
    public $matchesByDate = [];
    public $nextMatch = [];
    public $selectedMatch;

    // Scores ingeven
    public array $scores = [];
    public array $opponentMap = [];
    public array $newOpponentsFirst = [];
    public array $newOpponentsLast = [];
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
    public function openModal($playWeekId, $teamId)
    {
        // zoek de match
        $this->selectedMatch = PlayWeekTeam::with(['team', 'opponent'])
            ->where('play_week_id', $playWeekId)
            ->where('team_id', $teamId)
            ->first();

        // alle selecties ophalen voor juiste team en playweek
        $this->selectedPlayers = Selection::with('user')
            ->where('team_id', $this->selectedMatch->team_id)
            ->where('play_week_id', $this->selectedMatch->play_week_id)
            ->get();

        $this->opponentPlayers = $this->selectedMatch->opponent?->opponent_people()->get() ?? collect();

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

        // Berekening voor de volgende dag met match vanaf geselecteerde dag.
        $this->nextMatch = PlayWeekTeam::with('opponent', 'team')
            ->whereDate('play_day', '>=', $date)
            ->orderBy('play_day')
            ->orderBy('play_hour')
            ->get()
            ->groupBy('play_day')
            ->first() ?? collect(); // <-- fallback naar lege collection
    }

    private function generateCalendarDays()
    {
        // alle kalenderdagen bereken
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
        // alle matches laden
        $this->matchesByDate = [];
        $matches = PlayWeekTeam::with('opponent')
            ->whereMonth('play_day', $this->currentMonth)
            ->whereYear('play_day', $this->currentYear)
            ->get();

        // alle matches een array toevoegen op basis van datum
        foreach ($matches as $match) {
            $date = Carbon::parse($match->play_day)->toDateString();
            $this->matchesByDate[$date][] = $match;
        }
    }

    // scores ingeven
    public function saveScores()
    {
        // loop over alle geselecteerde spelers en haal indien beschikbaar de scores en tegenstanders op
        foreach ($this->selectedPlayers as $index => $selection) {
            $selectionId = $selection->id;
            $homeScore = $this->scores[$selectionId]['home'] ?? null;
            $awayScore = $this->scores[$selectionId]['away'] ?? null;
            $opponentId = $this->opponentMap[$selectionId] ?? null;

            $newFirst = $this->newOpponentsFirst[$selectionId] ?? null;
            $newLast = $this->newOpponentsLast[$selectionId] ?? null;

            // Nieuwe tegenstander aanmaken, indien geen tegenstanders beschikbaar
            if (!$opponentId && ($newFirst || $newLast)) {
                $opponent = OpponentPerson::create([
                    'first_name' => $newFirst ?? 'Onbekend',
                    'last_name' => $newLast ?? 'Onbekend',
                    'opponent_id' => $this->selectedMatch->opponent_id,
                ]);
                $opponentId = $opponent->id;
                $this->opponentMap[$selectionId] = $opponentId;
            }

            // Game opslaan als er scores zijn ingevuld
            if (!is_null($homeScore) && !is_null($awayScore)) {
                $existingGame = Game::where('selection_id', $selectionId)->first();

                // update als game al bestaat
                if ($existingGame) {
                    $existingGame->update([
                        'home_score' => $homeScore,
                        'away_score' => $awayScore,
                        'opponent_person_id' => $opponentId,
                        'order' => $index + 1,
                    ]);
                } else {
                    // create als game nog niet bestaat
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
//        opponentplayers refreshen
        $this->opponentPlayers = $this->selectedMatch->opponent?->opponent_people()->get() ?? collect();
        $this->newOpponentsFirst = [];
        $this->newOpponentsLast = [];
        $this->modalView = 'info';
    }

    public function cancelSave()
    {
        //reset inputs
        $this->scores = [];
        $this->opponentMap = [];
        $this->newOpponentsFirst = [];
        $this->newOpponentsLast = [];
        $this->modalView = 'info';
        // Herlaad de originele data uit de database
        $this->loadExistingScores(); // laad opnieuw $selectedPlayers, $scores, etc.
    }

    public function openScoreView($playWeekId, $teamId)
    {
        // selecteerde match ophalen
        $this->selectedMatch = PlayWeekTeam::with(['team', 'opponent'])
            ->where('play_week_id', $playWeekId)
            ->where('team_id', $teamId)
            ->first();

        // Kleine check om fouten te voorkomen, volgens ChatGPT
        if ($this->selectedMatch) {
            $this->selectedPlayers = Selection::with('user.seasonRegistration.ranking')
                ->where('team_id', $this->selectedMatch->team_id)
                ->where('play_week_id', $this->selectedMatch->play_week_id)
                ->get();

            // Gegevens vullen
            $this->loadExistingScores();
            $this->modalView = 'view';
        } else {
            $this->selectedPlayers = collect();
        }
    }

    public function loadExistingScores()
    {
        // bijhorende record zoeken
        foreach ($this->selectedPlayers as $selection) {
            $game = Game::where('selection_id', $selection->id)
                ->whereHas('selection', function ($query) use ($selection) {
                    $query->where('play_week_id', $selection->play_week_id);
                })
                ->first();
            // gegevens vullen
            if ($game) {
                $this->scores[$selection->id] = [
                    'home' => $game->home_score,
                    'away' => $game->away_score,
                    'opponent' => $game->opponent_person_id,
                ];
                $this->opponentMap[$selection->id] = $game->opponent_person_id;
            }
        }
    }

    public function render()
    {
        Carbon::setLocale('nl');
        $this->today = Carbon::now()->translatedFormat('j F');
        $games = Game::all();
        return view('livewire.livescore', compact('games'));
    }
}

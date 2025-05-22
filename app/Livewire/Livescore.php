<?php
namespace App\Livewire;

use App\Models\Game;
use App\Models\PlayWeekTeam;
use App\Models\Selection;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('layouts.ttc-westel-layout', ['developer' => 'Asan Yousoupov - R0915550','title' => 'Thuis Matches Livescores ingeven'])]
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
        $this->selectedMatch = PlayWeekTeam::with(['team', 'opponent'])
            ->where('play_week_id', $playWeekId)
            ->where('team_id', $teamId)
            ->first();

        if ($this->selectedMatch) {
            $this->selectedPlayers = Selection::with('user')
                ->where('team_id', $this->selectedMatch->team_id)
                ->where('play_week_id', $this->selectedMatch->play_week_id)
                ->get();

            $this->opponentPlayers = $this->selectedMatch->opponent?->opponent_people()->get() ?? collect();

            $this->loadExistingScores();
            $this->showModal = true;
            $this->modalView = 'info';
        } else {
            $this->selectedPlayers = collect();
            $this->opponentPlayers = collect();
            $this->showModal = false;
        }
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
        $this->modalView = 'info';
    }

    public function openScoreView($playWeekId, $teamId)
    {
        $this->selectedMatch = PlayWeekTeam::with(['team', 'opponent'])
            ->where('play_week_id', $playWeekId)
            ->where('team_id', $teamId)
            ->first();

        if ($this->selectedMatch) {
            $this->selectedPlayers = Selection::with('user.seasonRegistration.ranking')
                ->where('team_id', $this->selectedMatch->team_id)
                ->where('play_week_id', $this->selectedMatch->play_week_id)
                ->get();

            $this->loadExistingScores();
            $this->modalView = 'view';
        } else {
            $this->selectedPlayers = collect();
        }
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

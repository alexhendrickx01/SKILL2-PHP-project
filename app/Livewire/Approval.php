<?php

namespace App\Livewire;

use App\Models\Price;
use App\Models\SeasonRegistration;
use App\Models\Season;
use App\Models\SeasonType;
use App\Models\User;
use App\Traits\SweetAlertTrait;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class Approval extends Component
{
    // Youssouf Nait Salah - r1011105
    use SweetAlertTrait;
    use WithPagination;

    public $registrations;
    public $changes = [];
    public $showModal = false;

    // Pagination properties per season type
    public $currentPage = [];
    public $perPage = 5;

    public function submitChanges()
    {
        $season = Season::where('active', 1)->first();

        foreach ($this->changes as $userId => $change) {
            $registration = SeasonRegistration::where('user_id', $userId)->where('season_id', $season->id)->first();

            if (isset($change['payment'])) {
                $newPaid = $change['payment']['new'];

                // Apply the payment change
                DB::table('season_registrations')
                    ->where('user_id', $userId)
                    ->where('season_id', $season->id)
                    ->update(['payment_date' => $newPaid ? now() : null]);
            }

            if (isset($change['approval'])) {
                $newApproved = $change['approval']['new'];

                // Apply the approval change
                DB::table('season_registrations')
                    ->where('user_id', $userId)
                    ->where('season_id', $season->id)
                    ->update(['approval_date' => $newApproved ? now() : null]);

                if ($newApproved && $registration->user->type_id == 2) {
                    $registration->user->type_id = 3;
                    $registration->user->save();
                }
            }
        }

        // Clear the changes and close the modal
        $this->changes = [];
        $this->showModal = false;

        // Show success toast
        $this->swalToast("Wijzigingen succesvol ingediend", 'success');
    }

    public function togglePayment($userId)
    {
        $season = Season::where('active', 1)->first();
        $registration = SeasonRegistration::where('user_id', $userId)->where('season_id', $season->id)->first();

        if ($registration) {
            $wasPaid = !is_null($registration->payment_date);
            $newPaid = !$wasPaid;

            // Log the change in the $changes array
            $this->changes[$userId]['payment'] = [
                'name' => $registration->user->first_name,
                'season' => $registration->season->year,
                'amount' => $registration->price ?? '€?', // optional
                'old' => $wasPaid,
                'new' => $newPaid,
            ];
        }
    }

    public function toggleApproval($userId)
    {
        $season = Season::where('active', 1)->first();
        $registration = SeasonRegistration::where('user_id', $userId)->where('season_id', $season->id)->first();

        if ($registration) {
            $wasApproved = !is_null($registration->approval_date);
            $newApproved = !$wasApproved;

            // Log the change in the $changes array
            $this->changes[$userId]['approval'] = [
                'name' => $registration->user->first_name,
                'season' => $registration->season->year,
                'amount' => $registration->price ?? '€?', // optional
                'old' => $wasApproved,
                'new' => $newApproved,
            ];
        }
    }

    public function loadMore($seasonTypeId)
    {
        if (!isset($this->currentPage[$seasonTypeId])) {
            $this->currentPage[$seasonTypeId] = 1;
        }
        $this->currentPage[$seasonTypeId]++;
    }

    public function loadPrevious($seasonTypeId)
    {
        if (isset($this->currentPage[$seasonTypeId]) && $this->currentPage[$seasonTypeId] > 1) {
            $this->currentPage[$seasonTypeId]--;
        }
    }

    #[Layout("layouts.ttc-westel-layout")]
    public function render()
    {
        $seasonTypes = SeasonType::all();
        $activeSeason = Season::where('active', 1)->first();
        $activeSeasonId = $activeSeason ? $activeSeason->id : null;
        $prices = Price::where('seasonId', $activeSeasonId)->get()->keyBy('season_type_id');

        // Get all registrations for the active season
        $allRegistrations = SeasonRegistration::where("season_id", $activeSeasonId)
            ->with(['user', 'season'])
            ->get()
            ->groupBy('season_type_id');

        // Prepare paginated data per season type
        $paginatedRegistrations = [];
        foreach ($seasonTypes as $seasonType) {
            $registrationsForType = $allRegistrations->get($seasonType->id, collect());

            // Initialize current page if not set
            if (!isset($this->currentPage[$seasonType->id])) {
                $this->currentPage[$seasonType->id] = 1;
            }

            $currentPage = $this->currentPage[$seasonType->id];
            $offset = ($currentPage - 1) * $this->perPage;

            $paginatedRegistrations[$seasonType->id] = [
                'data' => $registrationsForType->slice($offset, $this->perPage),
                'currentPage' => $currentPage,
                'totalPages' => ceil($registrationsForType->count() / $this->perPage),
                'total' => $registrationsForType->count(),
                'hasMore' => $registrationsForType->count() > ($currentPage * $this->perPage),
                'hasPrevious' => $currentPage > 1
            ];
        }

        return view('livewire.approval', [
            'seasonTypes' => $seasonTypes,
            'prices' => $prices,
            'paginatedRegistrations' => $paginatedRegistrations,
        ]);
    }
}

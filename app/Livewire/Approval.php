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

class Approval extends Component
{
    use SweetAlertTrait;
    public $registrations;

    public function togglePayment($userId)
    {
        $activeSeason2 = Season::where('active', 1)->first();
        $activeSeasonId2 = $activeSeason2 ? $activeSeason2->id : null;

        // Retrieve the registration
        $registration = SeasonRegistration::where('user_id', $userId)
            ->where('season_id', $activeSeasonId2)
            ->first();

        if ($registration) {
            // Assign the current date to payment_date
            DB::table('season_registrations')
                ->where('user_id', $userId)
                ->where('season_id', $activeSeasonId2)
                ->update(['payment_date' => now()]);
            // Show success toast
            $this->swalToast("The payment has been verified",
                'info', [
                    'icon' => 'success'
                ]);
        }
    }

    public function toggleApproval($userId)
    {
        $activeSeason2 = Season::where('active', 1)->first();
        $activeSeasonId2 = $activeSeason2 ? $activeSeason2->id : null;

        $registration = SeasonRegistration::where('user_id', $userId)
            ->where('season_id', $activeSeasonId2)
            ->first();
        if ($registration) {
            DB::table('season_registrations')
                ->where('user_id', $userId)
                ->where('season_id', $activeSeasonId2)
                ->update(['approval_date' => now()]);

            $this->swalToast("The Registration has been Approved",
                'info', [
                    'icon' => 'success'
                ]);
        }
    }

    #[Layout("layouts.ttc-westel-layout")]
    public function render()
    {
        $seasonTypes = SeasonType::all();
        $activeSeason = Season::where('active', 1)->first();
        $activeSeasonId = $activeSeason ? $activeSeason->id : null;
        $prices = Price::where('seasonId', $activeSeasonId)->get()->keyBy('season_type_id');
        $approval = SeasonRegistration::where("season_id", $activeSeasonId)->get();

        return view('livewire.approval', [
            'seasonTypes' => $seasonTypes,
            'prices' => $prices,
            'userRegistrations' => $approval,  // Pass the grouped registrations
        ]);
    }
}


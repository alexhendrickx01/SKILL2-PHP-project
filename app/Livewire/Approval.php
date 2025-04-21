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
    use SweetAlertTrait;
    use WithPagination;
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
            $this->swalToast("De betaling is geverifieerd",
                'info', [
                    'icon' => 'success'
                ]);
        }
    }

    public function toggleApproval($userId)
    {
        $activeSeason = Season::where('active', 1)->first();
        $activeSeasonId = $activeSeason ? $activeSeason->id : null;

        $registration = SeasonRegistration::where('user_id', $userId)
            ->where('season_id', $activeSeasonId)
            ->first();

        if ($registration) {
            $user = User::find($userId);

            if ($user && $user->type_id == 2) {
                $user->type_id = 3;
                $user->save();
            }

            DB::table('season_registrations')
                ->where('user_id', $userId)
                ->where('season_id', $activeSeasonId)
                ->update(['approval_date' => now()]);

            $this->swalToast("De registratie is goedgekeurd", 'info', ['icon' => 'success']);
        }
    }



    #[Layout("layouts.ttc-westel-layout")]
    public function render()
    {
        $seasonTypes = SeasonType::all();
        $activeSeason = Season::where('active', 1)->first();
        $activeSeasonId = $activeSeason ? $activeSeason->id : null;
        $prices = Price::where('seasonId', $activeSeasonId)->get()->keyBy('season_type_id');

        // Use pagination here
        $approval = SeasonRegistration::where("season_id", $activeSeasonId)
            ->paginate(10); // Adjust the number of items per page

        return view('livewire.approval', [
            'seasonTypes' => $seasonTypes,
            'prices' => $prices,
            'userRegistrations' => $approval,  // Now this will be paginated
        ]);
    }

}


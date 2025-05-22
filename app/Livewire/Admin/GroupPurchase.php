<?php

namespace App\Livewire\Admin;

use App\Livewire\Forms\GroupPurchaseForm;
use App\Models\PersonGroupPurchase;
use App\Traits\SweetAlertTrait;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;

class GroupPurchase extends Component
{
//Ömer Ünlü
    use SweetAlertTrait;

    public $sortColumn = 'name';
    public $sortOrder = 'asc';
    public $showModal2 = false;
    public  $groupPurchaseId;
    public GroupPurchaseForm $groupPurchaseForm;
    public $openedGroupPurchase = null;



    public function setPrice( $groupPurchaseId, $materialId)
    {
        $this->groupPurchaseForm->savePrice(  $groupPurchaseId,$materialId);

        $this->swalToast('De prijs is opgeslagen.', 'success', [
            'icon' => 'success'
        ]);

        $this->groupPurchaseForm->reset();
    }



    public function openInfo($groupPurchaseId)
    {
        $this->groupPurchaseId = $groupPurchaseId;
        $this->showModal2 = true;
    }

    public function updated($name, $value)
    {
        // Reset any necessary state variables when modal is closed
        if ($name === 'showModal2' && $value === false) {
            $this->groupPurchaseId = null;
            $this->groupPurchaseForm->reset();
        }
    }

    public function paid( $userId, $groupPurchaseId, $materialId )
    {
        $paid = PersonGroupPurchase::query()
            ->where('user_id', $userId)
            ->where('group_purchase_id', $groupPurchaseId)
            ->where('material_id', $materialId)
            ->value('paid');

        if ($paid == 1) {
            DB::table('person_group_purchases')
                ->where('user_id', $userId)
                ->where('group_purchase_id', $groupPurchaseId)
                ->where('material_id', $materialId)
                ->update(['paid' => 0]);
        }
        else {
            DB::table('person_group_purchases')
                ->where('user_id', $userId)
                ->where('group_purchase_id', $groupPurchaseId)
                ->where('material_id', $materialId)
                ->update(['paid' => 1]);
        }
    }



    public function resetValues()
    {
        $this->reset('price');
        $this->resetErrorBag();
    }

    public function resort($column)
    {
        if ($this->sortColumn === $column) {
            $this->sortOrder = $this->sortOrder === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortOrder = 'asc';
        }

        $this->sortColumn = $column;
    }

    #[Layout('layouts.ttc-westel-layout', ['developer' => 'Ömer Ünlü - R0983508','title' => 'Materiaal beheren'])]
    public function render()
    {
        $allPurchases = PersonGroupPurchase::query()
            ->with(['user', 'material', 'groupPurchase'])
            ->get()
            ->map(function ($purchase) {
                $purchase->unique_id = $purchase->group_purchase_id . '_' . $purchase->material_id;
                return $purchase;
            });

        $groupPurchases = $allPurchases->sortBy([
            [$this->sortColumn, $this->sortOrder === 'asc' ? SORT_ASC : SORT_DESC],
        ])->values();

        $validPurchases = $allPurchases
            ->groupBy(fn($p) => $p->groupPurchase->id)
            ->filter(function ($group) {
                $first = $group->first();
                return Carbon::today()->lt(Carbon::parse($first->groupPurchase->deadline));
            })
            ->map(fn($group) => $group->first());

        $groupedPurchases = $allPurchases
            ->groupBy(fn($p) => $p->groupPurchase->id)
            ->map(function ($group) {
                $first = $group->first();
                if ($first->price !== null) {
                    return [
                        'firstPurchase' => $first,
                        'purchases' => $group->filter(fn($p) => $p->price !== null),
                    ];
                }
                return null;
            })
            ->filter();

        $total = PersonGroupPurchase::query()->TotalPriceForGroup($this->groupPurchaseId);

        return view('livewire.admin.group-purchase', compact(
            'groupPurchases',
            'validPurchases',
            'groupedPurchases',
            'total'
        ));
    }
}

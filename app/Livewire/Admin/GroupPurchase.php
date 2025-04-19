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
    use SweetAlertTrait;

    public $sortColumn = 'name';
    public $sortOrder = 'asc';
    public $showModal2 = false;
    public  $groupPurchaseId;

    #[Validate('required|numeric|min:0', as: 'price')]
    public float $price;

    public function openInfo($groupPurchaseId)
    {
        $this->groupPurchaseId = $groupPurchaseId;
        $this->showModal2 = true;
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

    public function  savePrice( $groupPurchaseId, $materialId)
    {
        $this->validateOnly('price');
        $this->price = trim($this->price);
        DB::table('person_group_purchases')
            ->where('user_id', auth()->user()->id)
            ->where('group_purchase_id', $groupPurchaseId)
            ->where('material_id', $materialId)
            ->update(['price' => $this->price]);

        $this->swalToast('De prijs is opgeslagen.', 'success', [
            'icon' => 'success'
        ]);

        $this->resetValues();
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

    public function getGroupedPurchasesProperty()
    {
        return PersonGroupPurchase::query()
            ->with(['user', 'material', 'groupPurchase'])
            ->get()
            ->groupBy('groupPurchase.id')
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
    }

    #[Layout('layouts.ttc-westel-layout', ['title' => 'Materiaal aankopen'])]
    public function render()
    {
        $groupPurchases = PersonGroupPurchase::query()
            ->join('materials', 'person_group_purchases.material_id', '=', 'materials.id')
            ->join('users', 'person_group_purchases.user_id', '=', 'users.id')
            ->join('group_purchases', 'person_group_purchases.group_purchase_id', '=', 'group_purchases.id')
            ->select(
                'person_group_purchases.*',
                'materials.description as material_description',
                'users.first_name',
                'users.last_name',
                'group_purchases.deadline'
            )
            ->orderBy($this->sortColumn, $this->sortOrder)
            ->get();

            $validPurchases = $groupPurchases
                ->groupBy('groupPurchase.id')
                ->filter(function ($group) {
                    $first = $group->first();
                    return Carbon::today()->lt(Carbon::parse($first->groupPurchase->deadline));
                })
                ->map(fn($group) => $group->first());


        $total = PersonGroupPurchase::query()->TotalPriceForGroup($this->groupPurchaseId);


        return view('livewire.admin.group-purchase', compact('groupPurchases', 'total', 'validPurchases'));
    }
}

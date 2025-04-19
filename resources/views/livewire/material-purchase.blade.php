<?php

namespace App\Livewire;

use App\Livewire\Forms\GroupPurchaseForm;
use App\Models\GroupPurchase;
use App\Models\Material;
use App\Models\PersonGroupPurchase;
use App\Traits\SweetAlertTrait;
use Illuminate\Support\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Component;

class MaterialPurchase extends Component
{
    use SweetAlertTrait;

    public $sortColumn = 'name';
    public $sortOrder = 'asc';
    public $showModal = false;
    public $showModal2 = false;
    public  $groupPurchaseId;
    public GroupPurchaseForm $groupPurchaseForm;


    public function newGroupPurchase()
    {
        $this->groupPurchaseForm->reset();
        $this->resetErrorBag();
        $this->showModal = true;

    }

    public function openInfo($groupPurchaseId)
    {
        $this->groupPurchaseId = $groupPurchaseId;
        $this->groupPurchaseForm->reset();
        $this->resetErrorBag();
        $this->showModal2 = true;
    }

    public function createGroupPurchase()
    {
        $this->groupPurchaseForm->addGroupPurchase();
        $this->showModal = false;

        $this->swalToast('De Aankoop is opgeslagen.', 'success', [
            'icon' => 'success'
        ]);
    }

    public function addMaterial($groupPurchaseId)
    {
        $this->groupPurchaseForm->addMaterial($groupPurchaseId);

        $this->groupPurchaseForm->reset();

        $this->swalToast('Je item(s) zijn opgeslagen en er is een mail verstuurd.', 'success', [
            'icon' => 'success'
        ]);

        $this->groupPurchaseForm->reset();
    }

    public function getGroupedPurchasesProperty()
    {
        return PersonGroupPurchase::query()
            ->with(['user', 'material', 'groupPurchase'])
            ->whereNotNull('price')
            ->get()
            ->groupBy('groupPurchase.id')
            ->map(function ($group) {
                return [
                    'firstPurchase' => $group->first(),
                    'purchases' => $group,
                ];
            });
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

        return view('livewire.material-purchase', compact('groupPurchases', 'validPurchases'));
    }
}

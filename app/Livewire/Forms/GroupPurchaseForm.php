<?php

namespace App\Livewire\Forms;

use App\Models\GroupPurchase;
use App\Models\Material;
use App\Models\PersonGroupPurchase;
use Auth;
use Carbon\Carbon;
use Livewire\Attributes\Validate;
use Livewire\Form;

class GroupPurchaseForm extends Form
{
    #[Validate('required', as: 'deadline')]
    public $deadline = null;
    #[Validate('required| max:150', as: 'description')]
    public $description = null;
    #[Validate('required|min:0', as: 'quantity')]
    public $quantity = null;

    public array $price = [];

    public $groupPurchaseId;
    public $materialId;

    public function addGroupPurchase()
    {
        $this->validate(
            [
                'deadline' => 'required|date',
                'description' => 'required|max:150',
                'quantity' => 'required|min:0'
            ]
        );

        $groupPurchase = GroupPurchase::create([
            'deadline' => Carbon::parse($this->deadline)->format('d-m-Y'),
            'active' =>  1
        ]);
        $this->groupPurchaseId = $groupPurchase->id;

        $material = Material::create([
            'description' => $this->description
        ]);
        $this->materialId = $material->id;

        $personGroupPurchase = PersonGroupPurchase::create([
            'user_id' => Auth::id(),
            'group_purchase_id' => $groupPurchase->id,
            'material_id' => $material->id,
            'quantity' => $this->quantity,
            'paid' => 0,
            'price' => null
        ]);
    }


    public function addMaterial( $groupPurchaseId)
    {
        $this->validate(
            [
                'description' => 'required|max:150',
                'quantity' => 'required|min:0'
            ]
        );

        $material = Material::create([
            'description' => $this->description
        ]);
        $this->materialId = $material->id;

        $personGroupPurchase = PersonGroupPurchase::create([
            'user_id' => Auth::id(),
            'group_purchase_id' => $groupPurchaseId,
            'material_id' => $material->id,
            'quantity' => $this->quantity,
            'paid' => 0,
            'price' => null
        ]);
    }

    public function addPrice($userId, $groupPurchaseId, $materialId)
    {
        $key = "{$userId}_{$groupPurchaseId}_{$materialId}";

        $this->validate([
            "prices.$key" => 'required|numeric|min:0'
        ]);

        $price = $this->prices[$key];

        $personGroupPurchase = PersonGroupPurchase::where('user_id', $userId)
            ->where('group_purchase_id', $groupPurchaseId)
            ->where('material_id', $materialId)
            ->first();

        if ($personGroupPurchase) {
            $personGroupPurchase->update([
                'price' => $price
            ]);
        }
    }


//    public function updateGroupPurchase()
//    {
//        $this->validate();
//        $groupPurchase = GroupPurchase::find($this->groupPurchaseId);
//        $groupPurchase->update([
//            'deadline' => $this->deadline,
//            'active' => $this->active
//        ]);
//
//        $material = Material::find($this->materialId);
//        $material->update([
//            'description' => $this->description
//        ]);
//
//        $personGroupPurchase = PersonGroupPurchase::where('user_id', $this->user_id)
//            ->where('group_purchase_id', $this->groupPurchaseId)
//            ->where('material_id', $this->materialId)
//            ->first();
//        $personGroupPurchase->update([
//            'group_purchase_id' => $groupPurchase->id,
//            'material_id' => $material->id,
//            'quantity' => $this->quantity,
//            'paid' => $this->paid,
//            'price' => $this->price
//        ]);
//    }
}

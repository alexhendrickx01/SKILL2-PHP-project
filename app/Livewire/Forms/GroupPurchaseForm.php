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

        $material = Material::create([
            'description' => $this->description
        ]);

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

        $personGroupPurchase = PersonGroupPurchase::create([
            'user_id' => Auth::id(),
            'group_purchase_id' => $groupPurchaseId,
            'material_id' => $material->id,
            'quantity' => $this->quantity,
            'paid' => 0,
            'price' => null
        ]);
    }
}

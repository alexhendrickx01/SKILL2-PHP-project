<?php

namespace App\Livewire\Forms;

use App\Models\Type;
use Livewire\Attributes\Validate;
use Livewire\Form;

class TypeForm extends Form
{
    public $id = null;
    #[Validate('required', 'string')]
    public $name = null;

    // make new type
    public function create(): void
    {
        $this->validate();
        Type::create([
            'name' => $this->name,
        ]);
    }

// update type
    public function update(Type $type): void
    {
        $this->validate();
        $type->update([
            'name' => $this->name,
        ]);
    }



}


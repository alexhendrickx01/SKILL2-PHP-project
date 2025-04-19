<?php

namespace App\Livewire\Forms;

use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Validate;
use Livewire\Form;
use App\Models\User;

class UserForm extends Form
{
    public $id = null;
    #[Validate('required', 'string', 'min:2')]
    public $first_name = null;
    #[Validate('required', 'string', 'min:2')]
    public $last_name = null;
    #[Validate('required', 'email', 'unique:users,email')]
    public $email = null;
    #[Validate('required', 'string', 'max:12')]
    public $telephone_number = null;
    #[Validate('required|exists:types,id', as: 'type')]
    public $type_id = null;

    // update selected user
    public function update(User $user): void
    {
        $this->validate();
        $user->update([
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'email' => $this->email,
            'telephone_number' => $this->telephone_number,
            'type_id' => $this->type_id,
        ]);
    }
    // concats first and last name to make a new collection 'name'
    public function transformUsers($users)
    {
        return $users->map(function ($user) {
            $user->name = $user->first_name . ' ' . $user->last_name; // Concatenate first and last name
            $user->type_name = $user->type->name; // Add type name
            return $user;
        });
    }
}

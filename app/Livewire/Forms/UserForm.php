<?php

namespace App\Livewire\Forms;

use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Validate;
use Livewire\Form;
use App\Models\User;
use Intervention\Image\Laravel\Facades\Image;
use Storage;
use Illuminate\Support\Str;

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

    // make new user
    public function create(): void
    {
            $this->validate();
            User::create([
                'first_name' => $this->first_name,
                'last_name' => $this->last_name,
                'email' => $this->email,
                'telephone_number' => $this->telephone_number,
                'type_id' => $this->type_id,
                'password' => bcrypt(Str::random(10)), // Generate a random password
            ]);
    }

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
}

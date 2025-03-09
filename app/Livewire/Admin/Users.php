<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Livewire\Component;
use Livewire\Attributes\Layout;

class Users extends Component
{
    // sort properties
    public $sortColumn = 'name';
    public $sortOrder = 'asc';




    #[Layout('layouts.ttc-westel-layout')]
    public function render()
    {
        $users = User::with('type')
            ->get()
            ->map(function ($user) {
            $user->name = $user->first_name . ' ' . $user->last_name;
            $user->type_name = $user->type ? $user->type->name : 'N/A';
            return $user;
        });
        return view('livewire.admin.users', compact('users'));

    }
}

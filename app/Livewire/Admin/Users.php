<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Livewire\Component;
use Livewire\Attributes\Layout;

class Users extends Component
{
    #[Layout('layouts.ttc-westel-layout')]
    public function render()
    {
        $users = User::all();
        return view('livewire.admin.users', ['users' => $users]);
    }
}

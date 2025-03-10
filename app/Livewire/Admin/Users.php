<?php

namespace App\Livewire\Admin;

use App\Models\Type;
use App\Models\User;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\WithPagination;

class Users extends Component
{
    // sort properties
    public $sortColumn = 'name';
    public $sortOrder = 'asc';

    // public properties
    public $filter;
    public $type = '%';

    //public $loading = 'Please wait...';
    //public $selectedRecord;
    //public $showModal = false;




    #[Layout('layouts.ttc-westel-layout')]
    public function render()
    {
        // fetch unique types
        $uniqueTypes = Type::orderBy('name')->get();

        // dropdown with all types
        $allTypes = Type::has('users')
            ->withCount('users')
            ->orderBy('name')
            ->get();


        $users = User::with('type')
            ->orderBy('name')
            ->searchName($this->filter)
            ->where('type_id', 'like', $this->type)

            ->get()
            ->map(function ($user) {
                $user->name = $user->first_name . ' ' . $user->last_name;
                $user->type_name = $user->type->name;
                return $user;
            });

        return view('livewire.admin.users', compact('users', 'allTypes', 'uniqueTypes'));

    }
}

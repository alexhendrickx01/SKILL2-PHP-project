<?php

namespace App\Livewire\Admin;

use App\Models\Type;
use App\Models\User;
use App\Traits\SweetAlertTrait;
use Livewire\Component;
use Livewire\Attributes\Layout;

class Users extends Component
{
    use SweetAlertTrait;
    // public properties
    public $sortColumn = 'name';
    public $sortOrder = 'asc';
    public $filter;
    public $type = '%';
    public $showActive = false;

    //public $loading = 'Please wait...';
    //public $selectedRecord;
    //public $showModal = false;

    // toggle active/inactive users
    public function toggleActive($userId)
    {
        $user = User::find($userId);
        $user->active = !$user->active;
        $user->save();
        $fullName = "{$user->first_name} {$user->last_name}";

        if ($user->active) {
            $this->swalToast("<b><i>{$fullName}</i></b> has been activated",
                'info', [
                    'icon' => 'success'
                ]);
        } else {
            $this->swalToast("<b><i>{$fullName}</i></b> has been deactivated",
                'info', [
                    'icon' => 'info'
                ]);
        }
    }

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



        $query = User::with('type')
            ->orderBy('name')
            ->searchName($this->filter)
            ->where('type_id', 'like', $this->type)
            ->when($this->showActive, function ($query) {
            $query->where('active', true);
        });

        $users = $query
            ->get()
            ->map(function ($user) {
                $user->name = $user->first_name . ' ' . $user->last_name;
                $user->type_name = $user->type->name;
                return $user;
            });

        return view('livewire.admin.users', compact('users', 'allTypes', 'uniqueTypes'));
    }
}

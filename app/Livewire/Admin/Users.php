<?php

namespace App\Livewire\Admin;

use App\Livewire\Forms\TypeForm;
use App\Models\Type;
use App\Models\User;
use App\Traits\SweetAlertTrait;
use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Livewire\Forms\UserForm;

class Users extends Component
{
    use SweetAlertTrait;
    // public properties
    public $sortColumn = 'name';
    public $sortOrder = 'asc';
    public $filter;
    public $type = '%';
    public $showActive = false;

    public $showTypeModal = false;
    public $showModal = false;

    public UserForm $form;
    public TypeForm $typeform;

    // toggle active/inactive users
    public function toggleActive($userId): void
    {
        $user = User::find($userId);
        $user->active = !$user->active;
        $user->save();
        $fullName = "$user->first_name $user->last_name";

        if ($user->active) {
            $this->swalToast("<b><i>$fullName</i></b> has been activated",
                'info', [
                    'icon' => 'success'
                ]);
        } else {
            $this->swalToast("<b><i>$fullName</i></b> has been deactivated",
                'info', [
                    'icon' => 'info'
                ]);
        }
    }


    // edit user
    public function editUser(User $user): void
    {
        $this->resetErrorBag();
        $this->form->fill($user);
        $this->showModal = true;
    }
    public function updateUser(User $user): void
    {
        $this->form->update($user);
        $this->showModal = false;
        $this->swalToast("The user <b><i>{$this->form->first_name}</i></b>  has been updated",
            'info', [
                'icon' => 'success'
            ]);
    }

    // shows modal to create new Type -- works 27-03-2025
    public  function newType(): void
    {
        $this->typeform->reset();
        $this->resetErrorBag();
        $this->showTypeModal = true;
    }
    public function createType(): void
    {
        $this->typeform->create();
        $this->showTypeModal = false;
        $this->swalToast("The type<b><i>{$this->typeform->name} </i></b> has been created",
            'info', [
                'icon' => 'success'
            ]);
    }

    public function editType(Type $type): void
    {
        $this->resetErrorBag();
        $this->typeform->fill($type);
        $this->showTypeModal = true;
    }

    public function updateType(Type $type): void
    {
        $this->typeform->update($type);
        $this->showTypeModal = false;
        $this->swalToast("The type <b><i>{$this->typeform->name}</i></b>  has been updated",
            'info', [
                'icon' => 'success'
            ]);
    }


    public function deleteType(Type $type): void
    {
        $type->delete();
        $this->swalToast("The type <b><i>$type->name</i></b>  has been deleted",
            'info', [
                'icon' => 'info'
            ]);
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
            ->searchName($this->filter) // filter on name
            ->where('type_id', 'like', $this->type) // filter on type
            ->when($this->showActive, function ($query) { // filter on active
                $query->where('active', true);
            });

        $users = $query
            ->get()
            ->map(function ($user) {
                $user->name = $user->first_name . ' ' . $user->last_name; //concat first and last name
                $user->type_name = $user->type->name;
                return $user;
            });
        return view('livewire.admin.users', compact('users', 'allTypes', 'uniqueTypes'));
    }
}

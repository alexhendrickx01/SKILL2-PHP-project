<?php

namespace App\Livewire;

use Livewire\Component;

class RegistrationPopup extends Component
{
    public $showPopup = false;

    protected $listeners = ['showConfirmationPopup'];

    public function showConfirmationPopup()
    {
        $this->showPopup = true;
    }

    public function render()
    {
        return view('livewire.registration-popup');
    }
}

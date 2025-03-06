<?php

namespace App\Livewire\Partials;

use Livewire\Component;

class Avatar extends Component
{
    public $avatar;
    public function render()
    {
        $this->avatar = 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->firstname);

        return view('livewire.partials.avatar');
    }
}

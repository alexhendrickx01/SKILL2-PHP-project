<?php
//Senne Fabri - R0987051
namespace App\Livewire\Partials;

use Livewire\Component;

class Avatar extends Component
{
    public $avatar;
    public function render()
    {
        $user = auth()->user();
        $profilePhotoUrl = $user->profile_photo_url;
        $initials = strtoupper(substr($user->first_name, 0, 2));

        return view('livewire.partials.avatar', compact('user', 'profilePhotoUrl', 'initials'));
    }
}

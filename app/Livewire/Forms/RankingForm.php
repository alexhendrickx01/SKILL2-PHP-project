<?php
//Asan Yousoupov r0915550
namespace App\Livewire\Forms;

use App\Models\Ranking;
use App\Models\SeasonRegistration;
use App\Models\User;
use Livewire\Attributes\Validate;
use Livewire\Form;

class RankingForm extends Form
{
    public $id = null;
    public $name = null;
    public $index = null;

    public function rules()
    {
        // If an ID exists, it's an update, otherwise it's a create
        $uniqueRule = $this->id ? 'unique:rankings,name,' . $this->id : 'unique:rankings,name';

        return [
            'name' => ['required', 'min:2', 'max:255', $uniqueRule],
        ];
    }

    // Create a new ranking
    public function create()
    {
        $this->validate();

        Ranking::create([
            'name' => $this->name,
            'player_index' => $this->index,
        ]);
    }

    // update the selected ranking
    public function update(Ranking $ranking) {
        $this->validate();
        $ranking->update([
            'name' => $this->name,
            'player_index' => $this->index,
        ]);
    }
}

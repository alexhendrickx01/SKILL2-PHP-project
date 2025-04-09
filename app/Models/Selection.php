<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Selection extends Model
{
    protected $guarded = ['id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function playWeekTeam()
    {
        return $this->belongsTo(PlayWeekTeam::class);
    }
    public function game()
    {
        return $this->hasMany(Game::class, 'selection_id');
    }

}

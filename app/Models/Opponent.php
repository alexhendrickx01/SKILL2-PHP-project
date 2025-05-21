<?php
//Asan Yousoupov r0915550
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Opponent extends Model
{
    protected $guarded = ['id', 'name'];
    public function play_week_teams()
    {
        return $this->hasMany(PlayWeekTeam::class, 'opponent_id');
    }
    public function opponent_people()
    {
        return $this->hasMany(OpponentPerson::class, 'opponent_id');
    }


}

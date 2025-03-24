<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlayWeekTeam extends Model
{
    protected $guarded = ['play_date', 'play_hour', 'home'];

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function playweek()
    {
        return $this->belongsTo(Playweek::class);
    }

    public function gameAttendance()
    {
        return $this->hasMany(GameAttendance::class, 'user_id');
    }

    public function selection()
    {
        return $this->hasMany(Selection::class);
    }

    public function opponent()
    {
        return $this->belongsTo(Opponent::class, 'opponent_id');
    }
}

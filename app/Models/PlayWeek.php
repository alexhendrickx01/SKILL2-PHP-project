<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlayWeek extends Model
{
    protected $guarded = ['id', 'name', 'start_date', 'end_date'];
    public function play_week_teams()
    {
        return $this->hasMany(PlayWeekTeam::class);
    }
    public function selections()
    {
        return $this->hasMany(Selection::class);
    }
}

<?php
//Asan Yousoupov r0915550
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlayWeekTeam extends Model
{
    use HasFactory;

    protected $guarded = ['play_date', 'play_hour', 'home'];

    public function team()
    {
        return $this->belongsTo(Team::class, 'team_id');
    }

    public function playweek()
    {
        return $this->belongsTo(Playweek::class, 'play_week_id');
    }

    public function gameAttendance() // we have a composite primary key
    {
        return $this->hasMany(GameAttendance::class)
            ->where('play_week_id', $this->play_week_id)
            ->where('team_id', $this->team_id);
    }



    public function selection() // we have a composite primary key
    {
        return $this->hasMany(Selection::class)
            ->where('play_week_id', $this->play_week_id)
            ->where('team_id', $this->team_id);
    }

    public function opponent()
    {
        return $this->belongsTo(Opponent::class, 'opponent_id');
    }
}

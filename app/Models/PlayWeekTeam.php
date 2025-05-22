<?php
//Asan Yousoupov r0915550
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlayWeekTeam extends Model
{
    use HasFactory;


//    protected $guarded = ['play_day', 'play_hour', 'home'];
    protected $fillable = [
        'team_id',
        'play_week_id',
        'play_day',
        'play_hour',
        'home',
        'opponent_id'
    ];

    public function team()
    {
        return $this->belongsTo(Team::class, 'team_id');
    }

    public function playWeek()
    {
        return $this->belongsTo(Playweek::class, 'play_week_id');
    }

    public function gameAttendances()
    {
        return $this->hasMany(GameAttendance::class, 'team_id', 'team_id')
            ->whereColumn('play_week_id', 'play_week_id');
    }

    public function selection() // we have a composite primary key
    {
        return $this->hasMany(Selection::class, 'team_id', 'team_id')
            ->whereColumn('play_week_id', 'play_week_id');
    }

    public function opponent()
    {
        return $this->belongsTo(Opponent::class, 'opponent_id');
    }
}

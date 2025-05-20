<?php
//Asan Yousoupov r0915550
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlayWeek extends Model
{
    protected $guarded = ['id', 'name', 'start_date', 'end_date'];
    public function play_week_teams()
    {
        return $this->hasMany(PlayWeekTeam::class, 'play_week_id');
    }

    // This method retrieves the play_week_id based on the given date
    public static function getPlayWeekIdByDate($date)
    {
        return self::where('start_date', '<=', $date)
            ->where('end_date', '>=', $date)
            ->value('id'); // Returns the play_week_id
    }
}

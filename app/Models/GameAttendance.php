<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GameAttendance extends Model
{
    protected $guarded = ['id', 'remark'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function playweekTeam()
    {
        return $this->belongsTo(PlayWeekTeam::class, 'play_week_id');
    }
}

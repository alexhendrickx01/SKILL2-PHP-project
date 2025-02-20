<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlayWeekTeam extends Model
{
    protected $guarded = ['play_date', 'play_hour', 'home'];
}

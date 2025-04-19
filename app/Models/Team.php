<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    use HasFactory;

    protected $guarded = ['id', 'name'];
    public function playWeekTeams()
    {
        return $this->hasMany(PlayWeekTeam::class, 'team_id');
    }
}

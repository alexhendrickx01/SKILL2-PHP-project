<?php
//Asan Yousoupov r0915550
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    protected $guarded = ['id', 'away_score', 'home_score', 'order'];

    public function opponent_people()
    {
        return $this->belongsTo(OpponentPerson::class);
    }

    public function selection()
    {
        return $this->belongsTo(Selection::class);
    }
}

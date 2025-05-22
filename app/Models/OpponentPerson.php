<?php
//Asan Yousoupov r0915550
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OpponentPerson extends Model
{
    protected $fillable = ['first_name', 'last_name', 'opponent_id'];

    public function games()
    {
        return $this->hasMany(Game::class);
    }

    public function opponent()
    {
        return $this->belongsTo(Opponent::class);
    }
}

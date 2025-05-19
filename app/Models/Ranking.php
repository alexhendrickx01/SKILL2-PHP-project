<?php
//Asan Yousoupov r0915550
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ranking extends Model
{
    use HasFactory;

    protected $fillable = [ 'name', 'player_index'];

    public function seasonRegistrations()
    {
        return $this->hasMany(SeasonRegistration::class, 'ranking_id'); // a rank has many season registrations
    }
}

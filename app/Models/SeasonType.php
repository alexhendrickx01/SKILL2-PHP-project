<?php
//Asan Yousoupov r0915550
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SeasonType extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function prices()
    {
        return $this->hasMany(Price::class);
    }
    public function season_registrations()
    {
        return $this->hasMany(SeasonRegistration::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ranking extends Model
{
    use HasFactory;

    protected $fillable = [ 'name'];

    public function seasonRegistrations()
    {
        return $this->hasMany(SeasonRegistration::class); // a rank has many season registrations
    }
}

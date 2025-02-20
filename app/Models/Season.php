<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Season extends Model
{
    use HasFactory;

    protected $guarded = ['id', 'year'];
    public function prices()
    {
        return $this->hasMany(Price::class);
    }
    public function seasonregistrations()
    {
        return $this->hasMany(SeasonRegistration::class);
    }
}

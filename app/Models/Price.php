<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Price extends Model
{
    // Youssouf Nait Salah - r1011105
    use HasFactory;

    protected $guarded = [];

    public function season()
    {
        return $this->belongsTo(Season::class)->withDefault();
    }
    public function seasonType()
    {
        return $this->belongsTo(SeasonType::class)->withDefault();
    }


}

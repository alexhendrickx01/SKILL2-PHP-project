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

    // This method retrieves the active season ID based on the current date
    public static function getActiveSeasonId()
    {
        return self::where('active', true)
            ->orWhere(function ($query) {
                $query->where('start_date', '<=', now())
                    ->where('end_date', '>=', now());
            })
            ->value('id'); // Returns the active season ID
    }
}

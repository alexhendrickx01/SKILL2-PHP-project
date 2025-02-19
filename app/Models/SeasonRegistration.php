<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeasonRegistration extends Model
{




    public  function user()
    {
        return $this->belongsTo(User::class);
    }

    public function ranking()
    {
        return $this->belongsTo(Ranking::class);
    }


}

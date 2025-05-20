<?php
//Senne Fabri - R0987051 & Omer Unlu
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainingDay extends Model
{
    protected $fillable = ['date'];

    public  function trainings()
    {
        return $this->hasMany(Training::class);
    }
}

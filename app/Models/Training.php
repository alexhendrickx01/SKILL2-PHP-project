<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Training extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function trainingAttendance()
    {
        return $this->hasMany(TrainingAttendance::class);
    }

    public function  trainingsType()
    {
        return $this->belongsTo(TrainingType::class);
    }

    public function  trainingsDay()
    {
        return $this->belongsTo(TrainingDay::class);
    }

}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use voku\helper\ASCII;

class Training extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function trainingAttendances()
    {
        return $this->hasMany(TrainingAttendance::class, 'training_day_id', 'training_type_id')
            ->where('training_type_id', $this->trainingsTypeId);
    }

    public function trainingType()
    {
        return $this->belongsTo(TrainingType::class, 'training_type_id');
    }


    public function trainingDay()
    {
        return $this->belongsTo(TrainingDay::class, 'training_day_id');
    }

    public function users()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}

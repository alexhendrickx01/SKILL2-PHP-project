<?php
//Senne Fabri - R0987051 & Omer Unlu
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrainingAttendance extends Model
{
    use HasFactory;

    protected $fillable = ['training_day_id', 'training_type_id', 'user_id' , 'comment' ];

    public function training()
    {
        return $this->belongsTo(Training::class, ['training_type_id', 'training_day_id'], ['training_type_id', 'training_day_id']);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}

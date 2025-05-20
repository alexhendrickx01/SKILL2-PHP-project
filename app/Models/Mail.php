<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mail extends Model
{
    // Youssouf Nait Salah - r1011105
    use HasFactory;

    protected $guarded = ['id'];

    protected $fillable = ['name', 'subject', 'content'];
}

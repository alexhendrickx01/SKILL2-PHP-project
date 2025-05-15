<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens;
    use HasFactory;
    use HasProfilePhoto;
    use Notifiable;

    public function attendedTrainings()
    {
        return $this->hasMany(TrainingAttendance::class, 'user_id');
    }

    public function trainings()
    {
        return $this->hasMany(Training::class, 'user_id');
    }

    public function seasonRegistration()
    {
        return $this->hasMany(SeasonRegistration::class, 'user_id');
    }

    public function gameAttendance()
    {
        return $this->hasMany(GameAttendance::class, 'user_id');
    }

    public function selection()
    {
        return $this->hasMany(Selection::class, 'user_id');
    }

    // a user can have 1 type
    public function type()
    {
        return $this->belongsTo(Type::class, 'type_id');
    }

    public function personGroupPurchases()
    {
        return $this->hasMany(PersonGroupPurchase::class, 'user_id');
    }





    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'type_id',
        'password',
        'telephone_number',
        'type_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array<int, string>
     */
    protected $appends = [
        'profile_photo_url',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function scopeSearchName($query, $search = '%')
    {
        return $query->whereRaw('first_name || " " || last_name LIKE ?', ["%{$search}%"]);
    }


}

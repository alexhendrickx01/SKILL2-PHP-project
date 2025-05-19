<?php
//Asan Yousoupov r0915550
namespace App\Models;

use App\Livewire\Forms\RegistrationForm;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Livewire\Attributes\Validate;

class SeasonRegistration extends Model
{
    use HasFactory;

    protected $guarded = ['id'];
    protected $fillable = ['user_id', 'ranking_id', 'season_id', 'season_type_id','description','payment_date','registration_date','approval_date'];

    // relation to user
    public  function user()
    {
        return $this->belongsTo(User::class); // a season registration belongs to a user
    }
    // relation to ranking
    public function ranking()
    {
        return $this->belongsTo(Ranking::class); // a season registration can belong to a ranking
    }
    // relation to season
    public function season()
    {
        return $this->belongsTo(Season::class); // a season registration belongs to a season
    }
    // relation to season type
    public function season_type()
    {
        return $this->belongsTo(SeasonType::class); // a season registration has a season type
    }
}

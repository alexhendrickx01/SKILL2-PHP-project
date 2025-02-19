<?php
// Alex Hendrickx
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    use HasFactory;

    protected $fillable = ['description'];

    // Relation with PersonGroupPurchase
    public function personGroupPurchases()
    {
        return $this->hasMany(PersonGroupPurchase::class);
    }
}

<?php
// Alex Hendrickx - r0892196

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Material extends Model
{

    protected $fillable = ['description'];

    // Relation with PersonGroupPurchase
    public function personGroupPurchases()
    {
        return $this->hasMany(PersonGroupPurchase::class);
    }
}

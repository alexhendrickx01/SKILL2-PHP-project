<?php
// Alex Hendrickx - r0892196

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GroupPurchase extends Model
{

    protected $fillable = ['deadline', 'active'];

    // Relation with PersonGroupPurchase
    public function personGroupPurchases()
    {
        return $this->hasMany(PersonGroupPurchase::class);
    }
}

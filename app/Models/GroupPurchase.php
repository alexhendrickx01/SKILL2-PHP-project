<?php
// Alex Hendrickx
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GroupPurchase extends Model
{
    use HasFactory;

    protected $fillable = ['deadline', 'active'];

    // Relation with PersonGroupPurchase
    public function personGroupPurchases()
    {
        return $this->hasMany(PersonGroupPurchase::class);
    }
}

<?php
// Alex Hendrickx - r0892196

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PersonGroupPurchase extends Model
{

    protected $fillable = ['user_id', 'group_purchase_id', 'material_id', 'quantity', 'paid', 'price'];

    // Relation with User
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relation with MaterialPurchase
    public function groupPurchase()
    {
        return $this->belongsTo(GroupPurchase::class);
    }

    // Relation with Material
    public function material()
    {
        return $this->belongsTo(Material::class);
    }

    public function scopeTotalPriceForGroup($query, $groupPurchaseId)
    {
        return $query->where('group_purchase_id', $groupPurchaseId)
            ->whereNotNull('price')
            ->sum('price');
    }

}

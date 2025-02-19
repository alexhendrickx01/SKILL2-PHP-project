<?php
// Alex Hendrickx
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PersonGroupPurchase extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'group_purchase_id', 'material_id', 'quantity', 'paid', 'price'];

    // Relation with User
    public function user()
    {
        return $this->belongsTo(User::class, 'userId');
    }

    // Relation with GroupPurchase
    public function groupPurchase()
    {
        return $this->belongsTo(GroupPurchase::class);
    }

    // Relation with Material
    public function material()
    {
        return $this->belongsTo(Material::class);
    }
}

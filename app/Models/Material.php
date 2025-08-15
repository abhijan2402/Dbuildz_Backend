<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    protected $fillable = [
        'site_id',
        'material_name',
        'category_id',
        'quantity',
        'unit',
        'amount_spent',
        'date_added',
    ];

    protected $casts = [
        'date_added' => 'date',
        'quantity' => 'decimal:2',
        'amount_spent' => 'decimal:2',
    ];
      public function site()
    {
        return $this->belongsTo(ConstructionSite::class);
    }

    public function category()
    {
        return $this->belongsTo(MaterialCategory::class, 'category_id');
    }

}

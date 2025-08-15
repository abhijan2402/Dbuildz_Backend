<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ConstructionSite extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'business_id',
        'user_id',
        'site_name',
        'address',
        'currency',
        'estimated_budget',
        'location',
        'progress',
        'total_spent'
    ];

   public function business()
    {
        return $this->belongsTo(Business::class, 'business_id');
    }

       public function user() {
        return $this->belongsTo(User::class,'user_id');
    }
}

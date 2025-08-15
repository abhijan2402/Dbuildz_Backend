<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CurrentSite extends Model
{
    use HasFactory;

    // Table name (optional if matches plural of class)
    protected $table = 'current_sites';

    // Fields that can be mass assigned
    protected $fillable = [
        'user_id',
        'site_id',
    ];

    /**
     * Relationship with User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relationship with Site
     */
    public function site()
    {
        return $this->belongsTo(ConstructionSite::class);
    }
}

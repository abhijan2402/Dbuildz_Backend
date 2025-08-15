<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaborEntry extends Model
{
    protected $fillable = [
        'site_id',
        'date',
        'masons',
        'helpers',
        'lady_helpers',
        'manual_total_wage',
        'override_comment',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function site()
    {
        return $this->belongsTo(ConstructionSite::class);
    }

    public function getTotalWageAttribute()
    {
        return $this->manual_total_wage ?? (
            ($this->masons * 800) + ($this->helpers * 600) + ($this->lady_helpers * 450)
        );
    }
}

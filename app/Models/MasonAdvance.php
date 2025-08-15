<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasonAdvance extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'site_id',
        'date',
        'mason_name',
        'amount'
    ];

    public function site()
    {
        return $this->belongsTo(ConstructionSite::class);
    }
}

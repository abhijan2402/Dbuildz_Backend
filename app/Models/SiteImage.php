<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteImage extends Model
{
    protected $fillable = ['site_id', 'image_path'];

    public function site()
    {
        return $this->belongsTo(ConstructionSite::class, 'site_id');
    }
}

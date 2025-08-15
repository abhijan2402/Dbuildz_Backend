<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Owner extends Model
{
    use SoftDeletes;

    protected $fillable = ['site_id', 'name', 'phone_number'];

    public function site()
    {
        return $this->belongsTo(ConstructionSite::class);
    }

    public function communicationLogs()
{
    return $this->hasMany(CommunicationLog::class);
}

}

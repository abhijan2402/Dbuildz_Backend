<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CashLog extends Model
{
    protected $fillable = ['user_id', 'site_id', 'date', 'amount'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function site()
    {
        return $this->belongsTo(ConstructionSite::class);
    }

    
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'monthly_price',
        'yearly_price',
        'users_limit',
        'sites_limit',
        'description'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

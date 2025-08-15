<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OwnerPayment extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'owner_id', 'payment_date', 'amount', 'notes'
    ];

    protected $dates = ['payment_date'];

    public function owner()
    {
        return $this->belongsTo(Owner::class);
    }
}

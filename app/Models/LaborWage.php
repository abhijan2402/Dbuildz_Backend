<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaborWage extends Model
{
    protected $fillable = [
        'mason_wage',
        'helper_wage',
        'lady_helper_wage',
        'currency',
    ];
}

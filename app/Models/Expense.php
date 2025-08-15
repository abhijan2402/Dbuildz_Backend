<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Expense extends Model
{
    use SoftDeletes;

    protected $table = 'expenses';

    protected $fillable = [
        'site_id',
        'category_id',
        'date',
        'description',
        'recipient',
        'amount',
        'created_by',
        'is_deleted'
    ];

    protected $dates = ['date', 'deleted_at'];

    // Relationships

    /**
     * Get the site related to the expense.
     */
    public function site()
    {
        return $this->belongsTo(ConstructionSite::class, 'site_id');
    }

    /**
     * Get the category related to the expense.
     */
    public function category()
    {
        return $this->belongsTo(MaterialCategory::class, 'category_id');
    }

      public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}

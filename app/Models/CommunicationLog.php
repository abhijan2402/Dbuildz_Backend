<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CommunicationLog extends Model
{
    use SoftDeletes;

    protected $fillable = ['owner_id', 'log_date', 'type', 'notes'];

    public function owner()
    {
        return $this->belongsTo(Owner::class);
    }
}

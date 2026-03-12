<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RateSetting extends Model
{
    protected $fillable = [
        'product_id',
        'kariger_rate',
        'thread_cutting_rate',
        'button_rate',
        'handwork_rate',
        'press_rate',
        'created_by'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}

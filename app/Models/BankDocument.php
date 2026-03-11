<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BankDocument extends Model
{
    protected $guarded = [];

    public function bankDetail()
    {
        return $this->belongsTo(BankDetail::class);
    }
}

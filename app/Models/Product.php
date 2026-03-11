<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $guarded = [];

    protected $casts = [
        'sizes'         => 'array',
        'fabric_colors' => 'array',
        'date'          => 'date',
    ];

    public function fabrics()
    {
        return $this->hasMany(ProductFabric::class);
    }

    public function fptEntries()
    {
        return $this->hasMany(FPTEntry::class);
    }

    public function gptEntry()
    {
        return $this->hasOne(GPTEntry::class);
    }

    public function ppEntry()
    {
        return $this->hasOne(PPEntry::class);
    }

    public function cuttingDetails()
    {
        return $this->hasMany(CuttingDetail::class);
    }

    public function lineAssignments()
    {
        return $this->hasMany(LineAssignment::class);
    }

    public function qcProcesses()
    {
        return $this->hasMany(QCProcess::class);
    }

    public function rateSettings()
    {
        return $this->hasMany(RateSetting::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}

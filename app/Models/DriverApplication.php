<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DriverApplication extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'has_license',
        'vehicle_type',
        'owns_vehicle',
        'consented_at',
        'ip_address',
    ];

    protected $casts = [
        'has_license' => 'boolean',
        'owns_vehicle' => 'boolean',
        'consented_at' => 'datetime',
    ];
}

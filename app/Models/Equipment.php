<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Equipment extends Model
{
    protected $table = 'equipment';

    protected $fillable = [
        'name', 'type', 'serial_number', 'purchase_date',
        'status', 'last_maintenance_date', 'next_maintenance_date', 'notes',
    ];

    protected $casts = [
        'purchase_date'         => 'date',
        'last_maintenance_date' => 'date',
        'next_maintenance_date' => 'date',
    ];
}
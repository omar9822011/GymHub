<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Trainer extends Model
{
    protected $fillable = ['name', 'phone', 'email', 'specialty', 'hire_date', 'salary', 'is_active'];

    protected $casts = [
        'hire_date' => 'date',
        'is_active' => 'boolean',
    ];

    public function gymClasses(): HasMany
    {
        return $this->hasMany(GymClass::class);
    }
}

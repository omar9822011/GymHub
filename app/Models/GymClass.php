<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class GymClass extends Model
{
    protected $fillable = [
        'trainer_id', 'name', 'description', 'capacity',
        'day_of_week', 'start_time', 'end_time', 'is_active',
    ];

    protected $casts = ['is_active' => 'boolean'];

    public function trainer(): BelongsTo
    {
        return $this->belongsTo(Trainer::class);
    }

    public function members(): BelongsToMany
    {
        return $this->belongsToMany(Member::class)->withTimestamps();
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InpatientRoom extends Model
{
    protected $fillable = [
        'room_number',
        'room_name',
        'room_class',
        'floor',
        'daily_rate',
        'status',
        'notes',
    ];

    protected $casts = [
        'daily_rate' => 'decimal:2',
    ];

    public function beds(): HasMany
    {
        return $this->hasMany(InpatientBed::class, 'room_id');
    }

    public function availableBeds(): HasMany
    {
        return $this->beds()->where('status', 'tersedia');
    }
}

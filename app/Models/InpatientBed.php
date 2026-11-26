<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InpatientBed extends Model
{
    protected $fillable = [
        'room_id',
        'bed_number',
        'status',
        'notes',
    ];

    public function room(): BelongsTo
    {
        return $this->belongsTo(
            InpatientRoom::class,
            'room_id'
        );
    }
}

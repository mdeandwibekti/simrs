<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IgdTreatment extends Model
{
    protected $fillable = [
        'igd_visit_id',
        'performed_by',
        'doctor_id',
        'treatment_type',
        'treatment_name',
        'description',
        'quantity',
        'unit_price',
        'subtotal',
        'status',
        'performed_at',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'unit_price' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'performed_at' => 'datetime',
    ];

    public function igdVisit(): BelongsTo
    {
        return $this->belongsTo(IgdVisit::class);
    }

    public function performedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'performed_by');
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }
}

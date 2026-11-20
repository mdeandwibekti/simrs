<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceTariff extends Model
{
    protected $fillable = [
        'code',
        'name',
        'category',
        'description',
        'price',
        'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean',
    ];
}
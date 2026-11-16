<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PromoCode extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'type',
        'value',
        'min_spend',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'value' => 'float',
            'min_spend' => 'float',
            'is_active' => 'boolean',
        ];
    }
}

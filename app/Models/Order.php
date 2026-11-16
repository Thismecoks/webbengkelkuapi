<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'user_id',
        'subtotal',
        'shipping_cost',
        'discount',
        'total',
        'status',
        'payment_method',
        'shipping_method',
        'shipping_address',
        'notes',
        'promo_code',
    ];

    protected $appends = [
        'total_items',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'float',
            'shipping_cost' => 'float',
            'discount' => 'float',
            'total' => 'float',
        ];
    }

    public function totalItems(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->items()->sum('quantity')
        );
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}

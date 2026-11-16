<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'price',
        'original_price',
        'category',
        'image_url',
        'images',
        'rating',
        'review_count',
        'stock',
        'brand',
        'sku',
        'is_popular',
        'is_new',
        'specifications',
        'compatible_vehicles',
    ];

    protected $appends = [
        'discount_percent',
        'has_discount',
        'is_in_stock',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'float',
            'original_price' => 'float',
            'rating' => 'float',
            'review_count' => 'integer',
            'stock' => 'integer',
            'is_popular' => 'boolean',
            'is_new' => 'boolean',
            'images' => 'array',
            'specifications' => 'array',
            'compatible_vehicles' => 'array',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Product $product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->name).'-'.Str::random(5);
            }
        });
    }

    public function discountPercent(): Attribute
    {
        return Attribute::make(
            get: function () {
                if ($this->original_price && $this->original_price > $this->price) {
                    return round((($this->original_price - $this->price) / $this->original_price) * 100);
                }

                return 0;
            }
        );
    }

    public function hasDiscount(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->original_price && $this->original_price > $this->price
        );
    }

    public function isInStock(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->stock > 0
        );
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class)->latest();
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function wishlists(): HasMany
    {
        return $this->hasMany(Wishlist::class);
    }
}

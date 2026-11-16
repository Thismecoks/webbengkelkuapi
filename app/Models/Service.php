<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Service extends Model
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
        'rating',
        'review_count',
        'duration_minutes',
        'includes',
        'is_available',
        'is_popular',
    ];

    protected $appends = [
        'discount_percent',
        'has_discount',
        'duration_text',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'float',
            'original_price' => 'float',
            'rating' => 'float',
            'review_count' => 'integer',
            'duration_minutes' => 'integer',
            'is_available' => 'boolean',
            'is_popular' => 'boolean',
            'includes' => 'array',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Service $service) {
            if (empty($service->slug)) {
                $service->slug = Str::slug($service->name).'-'.Str::random(5);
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

    public function durationText(): Attribute
    {
        return Attribute::make(
            get: function () {
                if ($this->duration_minutes < 60) {
                    return "{$this->duration_minutes} menit";
                }
                $hours = intdiv($this->duration_minutes, 60);
                $mins = $this->duration_minutes % 60;
                if ($mins === 0) {
                    return "{$hours} jam";
                }

                return "{$hours} jam {$mins} menit";
            }
        );
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(ServiceBooking::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Property extends Model
{
    /** @use HasFactory<\Database\Factories\PropertyFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'city_id',
        'property_type_id',
        'title',
        'slug',
        'description',
        'transaction_type',
        'rental_period',
        'price',
        'currency',
        'surface',
        'bedrooms',
        'living_rooms',
        'bathrooms',
        'floor',
        'construction_year',
        'neighborhood',
        'address',
        'latitude',
        'longitude',
        'garage',
        'garden',
        'pool',
        'terrace',
        'balcony',
        'elevator',
        'air_conditioning',
        'security',
        'status',
        'is_active',
        'is_featured',
        'published_at',
        'meta_title',
        'meta_description',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'garage' => 'boolean',
            'garden' => 'boolean',
            'pool' => 'boolean',
            'terrace' => 'boolean',
            'balcony' => 'boolean',
            'elevator' => 'boolean',
            'air_conditioning' => 'boolean',
            'security' => 'boolean',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Property $property) {
            if (empty($property->slug)) {
                $property->slug = $property->generateUniqueSlug($property->title);
            }
        });

        static::saving(function (Property $property) {
            if ($property->transaction_type === 'vente') {
                $property->rental_period = null;
            } elseif (empty($property->rental_period)) {
                $property->rental_period = 'mois';
            }

            if (empty($property->meta_title)) {
                $property->meta_title = Str::limit($property->title, 60, '');
            }

            if (empty($property->meta_description)) {
                $property->meta_description = Str::limit(strip_tags((string) $property->description), 155);
            }
        });
    }

    public function generateUniqueSlug(string $title): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $i = 1;

        while (static::where('slug', $slug)->exists()) {
            $slug = "{$base}-{$i}";
            $i++;
        }

        return $slug;
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function propertyType(): BelongsTo
    {
        return $this->belongsTo(PropertyType::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(PropertyImage::class)->orderBy('position');
    }

    public function mainImage(): HasOne
    {
        return $this->hasOne(PropertyImage::class)->where('is_main', true);
    }

    public function favorites(): HasMany
    {
        return $this->hasMany(Favorite::class);
    }

    public function favoritedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favorites')->withTimestamps();
    }

    public function contacts(): HasMany
    {
        return $this->hasMany(Contact::class);
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published')->where('is_active', true);
    }

    public function scopeForSale($query)
    {
        return $query->where('transaction_type', 'vente');
    }

    public function scopeForRent($query)
    {
        return $query->where('transaction_type', 'location');
    }

    public function scopeRentalPeriod($query, string $period)
    {
        return $query->where('transaction_type', 'location')->where('rental_period', $period);
    }

    public function isShortTermRental(): bool
    {
        return $this->transaction_type === 'location' && $this->rental_period === 'jour';
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }
}

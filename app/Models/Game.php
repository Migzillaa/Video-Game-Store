<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Game extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'slug',
        'description',
        'genre_id',
        'platform_id',
        'price',
        'release_year',
        'developer',
        'publisher',
        'image_url',
        'rating',
        'stock_quantity',
        'is_featured',
        'is_on_sale',
        'sale_price',
        'views'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'price' => 'decimal:2',
        'sale_price' => 'decimal:2',
        'rating' => 'decimal:1',
        'is_featured' => 'boolean',
        'is_on_sale' => 'boolean',
        'release_year' => 'integer',
        'stock_quantity' => 'integer',
        'views' => 'integer'
    ];

    /**
     * Automatically generate slug from title when creating/updating.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($game) {
            $game->slug = Str::slug($game->title);
        });

        static::updating(function ($game) {
            $game->slug = Str::slug($game->title);
        });
    }

    /**
     * Get the route key for the model (for SEO-friendly URLs).
     */
    public function getRouteKeyName()
    {
        return 'slug';
    }

    /**
     * Get the current price (sale price if on sale).
     */
    public function currentPrice(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->is_on_sale && $this->sale_price 
                ? $this->sale_price 
                : $this->price
        );
    }

    /**
     * Get the discount percentage if on sale.
     */
    public function discountPercentage(): Attribute
    {
        return Attribute::make(
            get: function () {
                if (!$this->is_on_sale || !$this->sale_price || $this->price <= 0) {
                    return 0;
                }
                return round((($this->price - $this->sale_price) / $this->price) * 100);
            }
        );
    }

    /**
     * Check if game is in stock.
     */
    public function inStock(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->stock_quantity > 0
        );
    }

    /**
     * Scope: Featured games.
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Scope: Games on sale.
     */
    public function scopeOnSale($query)
    {
        return $query->where('is_on_sale', true)
                    ->whereNotNull('sale_price')
                    ->where('sale_price', '>', 0);
    }

    /**
     * Scope: Games in stock.
     */
    public function scopeInStock($query)
    {
        return $query->where('stock_quantity', '>', 0);
    }

    /**
     * Scope: Search games by title or description.
     */
    public function scopeSearch($query, $search)
    {
        return $query->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
    }

    /**
     * Scope: Filter by genre.
     */
    public function scopeByGenre($query, $genreSlug)
    {
        return $query->whereHas('genre', function ($q) use ($genreSlug) {
            $q->where('slug', $genreSlug);
        });
    }

    /**
     * Scope: Filter by platform.
     */
    public function scopeByPlatform($query, $platformSlug)
    {
        return $query->whereHas('platform', function ($q) use ($platformSlug) {
            $q->where('slug', $platformSlug);
        });
    }

    /**
     * Scope: Sort games by various criteria.
     */
    public function scopeSortBy($query, $sort = 'newest')
    {
        return match($sort) {
            'price_low' => $query->orderBy('price'),
            'price_high' => $query->orderBy('price', 'desc'),
            'rating' => $query->orderBy('rating', 'desc'),
            'newest' => $query->orderBy('release_year', 'desc'),
            'oldest' => $query->orderBy('release_year'),
            'name_asc' => $query->orderBy('title'),
            'name_desc' => $query->orderBy('title', 'desc'),
            default => $query->orderBy('created_at', 'desc')
        };
    }

    /**
     * A game belongs to a genre.
     */
    public function genre()
    {
        return $this->belongsTo(Genre::class);
    }

    /**
     * A game belongs to a platform.
     */
    public function platform()
    {
        return $this->belongsTo(Platform::class);
    }

    /**
     * Increment view count.
     */
    public function incrementViews()
    {
        $this->increment('views');
    }
}
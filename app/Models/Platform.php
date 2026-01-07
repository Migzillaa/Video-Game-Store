<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Platform extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'slug',
        'description'
    ];

    /**
     * Automatically generate slug from name when creating/updating.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($platform) {
            $platform->slug = Str::slug($platform->name);
        });

        static::updating(function ($platform) {
            $platform->slug = Str::slug($platform->name);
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
     * A platform has many games.
     */
    public function games()
    {
        return $this->hasMany(Game::class);
    }
}
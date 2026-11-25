<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'image_path',
        'image',
    ];

    /**
     * Get the canonical image URL attribute for storefront & admin display.
     */
    public function getImageUrlAttribute(): string
    {
        // 1. Direct image_path attribute
        if (isset($this->attributes['image_path']) && !empty($this->attributes['image_path'])) {
            $path = ltrim($this->attributes['image_path'], '/');
            if (file_exists(public_path($path))) {
                return asset($path);
            }
        }

        // 2. Direct image attribute
        if (isset($this->attributes['image']) && !empty($this->attributes['image'])) {
            $path = ltrim($this->attributes['image'], '/');
            if (file_exists(public_path($path))) {
                return asset($path);
            }
        }

        // 3. Category image mapping JSON file
        $mapFile = public_path('bawanytraders/assets/categories/category_map.json');
        if (!empty($this->slug) && file_exists($mapFile)) {
            $map = json_decode(file_get_contents($mapFile), true) ?: [];
            if (!empty($map[$this->slug])) {
                $mappedPath = ltrim($map[$this->slug], '/');
                if (file_exists(public_path($mappedPath))) {
                    return asset($mappedPath);
                }
            }
        }

        // 4. Physical uploaded file matching slug in assets/categories
        if (!empty($this->slug)) {
            $dir = public_path('bawanytraders/assets/categories');
            if (is_dir($dir)) {
                $matches = glob($dir . '/' . $this->slug . '.*');
                if (!empty($matches)) {
                    $relativePath = 'bawanytraders/assets/categories/' . basename($matches[0]);
                    return asset($relativePath);
                }
                $matchesPrefix = glob($dir . '/' . $this->slug . '-*.*');
                if (!empty($matchesPrefix)) {
                    $relativePath = 'bawanytraders/assets/categories/' . basename($matchesPrefix[0]);
                    return asset($relativePath);
                }
            }
        }

        // 5. Pre-existing static assets map
        $staticMap = [
            'smart-watches' => 'bawanytraders/images/cat-watches.png',
            'smart-watch' => 'bawanytraders/images/cat-watches.png',
            'audio-earbuds' => 'bawanytraders/images/cat-audio.png',
            'earbuds' => 'bawanytraders/images/cat-audio.png',
            'headphones' => 'bawanytraders/images/cat-audio.png',
            'charging-cables' => 'bawanytraders/images/cat-charging.png',
            'cables' => 'bawanytraders/images/cat-charging.png',
            'smart-home' => 'bawanytraders/images/cat-smarthome.png',
            'car-accessories' => 'bawanytraders/images/cat-car.png',
            'electronics' => 'bawanytraders/images/cat-smarthome.png',
        ];

        if (!empty($this->slug) && isset($staticMap[$this->slug])) {
            $staticPath = $staticMap[$this->slug];
            if (file_exists(public_path($staticPath))) {
                return asset($staticPath);
            }
        }

        return asset('bawanytraders/images/logo.png');
    }

    /**
     * Get courses (products) belonging to this category.
     */
    public function courses()
    {
        return $this->hasMany(Product::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($category) {
            if (empty($category->slug)) {
                $category->slug = \Illuminate\Support\Str::slug($category->name);
            }
        });

        static::updating(function ($category) {
            if (empty($category->slug)) {
                $category->slug = \Illuminate\Support\Str::slug($category->name);
            }
        });
    }
}


<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Schema;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products';

    protected $attributes = [
        'monthly_price' => 0,
    ];

    protected $fillable = [
        'name',
        'slug',
        'sku',
        'description',
        'long_description',
        'instructor',
        'intro_video_url',
        'weekly_price',
        'monthly_price',
        'image_path',
        'category_id',
        'is_free',
        'purchase_model',
        'stock',
        'low_stock_threshold',
        'status',
        'is_featured',
        'sale_price',
        'cost_price',
        'meta_title',
        'meta_description',
        'colors',
        'gallery',
    ];

    public function getRegularPriceAttribute(): float
    {
        return (float) ($this->attributes['weekly_price'] ?? $this->attributes['price'] ?? 0);
    }

    public function getSalePriceAttribute()
    {
        if (array_key_exists('sale_price', $this->attributes) && $this->attributes['sale_price'] !== null && $this->attributes['sale_price'] !== '') {
            $saleVal = (float) $this->attributes['sale_price'];
            return $saleVal > 0 ? $saleVal : null;
        }

        if (array_key_exists('monthly_price', $this->attributes) && $this->attributes['monthly_price'] !== null && $this->attributes['monthly_price'] !== '') {
            $monthlyVal = (float) $this->attributes['monthly_price'];
            return ($monthlyVal > 0 && !array_key_exists('sale_price', $this->attributes)) ? $monthlyVal : null;
        }

        return null;
    }

    public function setSalePriceAttribute($value)
    {
        $val = ($value !== null && $value !== '') ? $value : 0;
        if (Schema::hasColumn('products', 'sale_price')) {
            $this->attributes['sale_price'] = $value;
        } else {
            $this->attributes['monthly_price'] = $val;
        }
    }

    public function getHasValidSaleAttribute(): bool
    {
        $regular = $this->regular_price;
        $sale = $this->sale_price;

        return !is_null($sale)
            && (float) $sale > 0
            && $regular > 0
            && (float) $sale < $regular;
    }

    public function getEffectivePriceAttribute(): float
    {
        if ($this->has_valid_sale) {
            return (float) $this->sale_price;
        }
        return $this->regular_price;
    }

    public function getDiscountPercentageAttribute(): int
    {
        if (!$this->has_valid_sale) {
            return 0;
        }
        $regular = $this->regular_price;
        $sale = (float) $this->sale_price;
        return (int) round((($regular - $sale) / $regular) * 100);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($product) {
            if (empty($product->slug)) {
                $product->slug = \Illuminate\Support\Str::slug($product->name);
            }
            if (empty($product->sku) && Schema::hasColumn('products', 'sku')) {
                $product->sku = 'BT-P-' . str_pad(mt_rand(1, 99999), 5, '0', STR_PAD_LEFT);
            }
            if (is_null($product->image_path)) {
                $product->image_path = '';
            }
            if (!isset($product->attributes['monthly_price']) || is_null($product->attributes['monthly_price'])) {
                $product->attributes['monthly_price'] = 0;
            }
        });

        static::updating(function ($product) {
            if (empty($product->slug)) {
                $product->slug = \Illuminate\Support\Str::slug($product->name);
            }
        });
    }

    public function getStockStatusAttribute()
    {
        if ($this->stock <= 0) {
            return 'out_of_stock';
        }
        if ($this->stock <= $this->low_stock_threshold) {
            return 'low_stock';
        }
        return 'in_stock';
    }

    protected $appends = [
        'regular_price',
        'sale_price',
        'has_valid_sale',
        'effective_price',
        'discount_percentage',
        'image_url',
        'stock',
        'low_stock_threshold',
        'stock_status',
        'gallery',
    ];

    public function getImageUrlAttribute(): string
    {
        $path = trim($this->attributes['image_path'] ?? '');

        if (empty($path)) {
            return asset('bawanytraders/assets/baby_products.png');
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        $cleanPath = ltrim($path, '/');

        if (file_exists(public_path($cleanPath))) {
            return asset($cleanPath);
        }

        if (str_starts_with($cleanPath, 'storage/')) {
            $storagePath = substr($cleanPath, 8);
            if (file_exists(storage_path('app/public/' . $storagePath))) {
                return asset($cleanPath);
            }
        }

        // Case-insensitive / glob matching fallback for Linux hosting
        $dir = public_path(dirname($cleanPath));
        $baseName = basename($cleanPath);
        if (is_dir($dir)) {
            $matches = glob($dir . '/' . $baseName);
            if (!empty($matches)) {
                $foundRelative = dirname($cleanPath) . '/' . basename($matches[0]);
                return asset($foundRelative);
            }
        }

        return asset($cleanPath);
    }

    public function getStockAttribute()
    {
        if (array_key_exists('stock', $this->attributes) && $this->attributes['stock'] !== null && $this->attributes['stock'] !== '') {
            return (int) $this->attributes['stock'];
        }
        if (!empty($this->instructor)) {
            $decoded = json_decode($this->instructor, true);
            if (is_array($decoded) && isset($decoded['stock']) && $decoded['stock'] !== null) {
                return (int) $decoded['stock'];
            }
        }
        return 0;
    }

    public function setStockAttribute($value)
    {
        if (Schema::hasColumn('products', 'stock')) {
            $this->attributes['stock'] = $value;
        } else {
            $decoded = !empty($this->instructor) ? (json_decode($this->instructor, true) ?: []) : [];
            if (!is_array($decoded)) {
                $decoded = [];
            }
            $decoded['stock'] = ($value !== null && $value !== '') ? (int) $value : 0;
            $this->attributes['instructor'] = json_encode($decoded);
        }
    }

    public function getLowStockThresholdAttribute()
    {
        if (array_key_exists('low_stock_threshold', $this->attributes) && $this->attributes['low_stock_threshold'] !== null && $this->attributes['low_stock_threshold'] !== '') {
            return (int) $this->attributes['low_stock_threshold'];
        }
        if (!empty($this->instructor)) {
            $decoded = json_decode($this->instructor, true);
            if (is_array($decoded) && isset($decoded['low_stock_threshold']) && $decoded['low_stock_threshold'] !== null) {
                return (int) $decoded['low_stock_threshold'];
            }
        }
        return 5;
    }

    public function setLowStockThresholdAttribute($value)
    {
        if (Schema::hasColumn('products', 'low_stock_threshold')) {
            $this->attributes['low_stock_threshold'] = $value;
        } else {
            $decoded = !empty($this->instructor) ? (json_decode($this->instructor, true) ?: []) : [];
            if (!is_array($decoded)) {
                $decoded = [];
            }
            $decoded['low_stock_threshold'] = ($value !== null && $value !== '') ? (int) $value : 5;
            $this->attributes['instructor'] = json_encode($decoded);
        }
    }

    public function getColorsAttribute()
    {
        $raw = $this->attributes['instructor'] ?? $this->instructor ?? null;
        if (empty($raw)) {
            return [];
        }

        $decoded = is_string($raw) ? json_decode($raw, true) : (is_array($raw) ? $raw : []);
        if (is_array($decoded)) {
            if (isset($decoded['colors']) && is_array($decoded['colors'])) {
                return $decoded['colors'];
            }
            if (array_is_list($decoded)) {
                return $decoded;
            }
        }

        return [];
    }

    public function setColorsAttribute($value)
    {
        $raw = $this->attributes['instructor'] ?? $this->instructor ?? null;
        $decoded = !empty($raw) ? (is_string($raw) ? json_decode($raw, true) : (is_array($raw) ? $raw : [])) : [];
        if (!is_array($decoded)) {
            $decoded = [];
        }
        if (!empty($value) && is_array($value)) {
            $decoded['colors'] = $value;
        } else {
            unset($decoded['colors']);
        }
        $json = !empty($decoded) ? json_encode($decoded, JSON_UNESCAPED_SLASHES) : null;
        $this->attributes['instructor'] = $json;
    }

    public function getGalleryAttribute(): array
    {
        $raw = $this->attributes['instructor'] ?? $this->instructor ?? null;
        if (empty($raw)) {
            return [];
        }

        $decoded = is_string($raw) ? json_decode($raw, true) : (is_array($raw) ? $raw : []);
        if (is_array($decoded) && isset($decoded['gallery']) && is_array($decoded['gallery'])) {
            return array_values(array_filter(array_map(function($path) {
                if (empty($path)) return null;
                if (str_starts_with($path, 'bawanytraders/') || str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/')) {
                    return $path;
                }
                return 'bawanytraders/assets/products/' . ltrim($path, '/');
            }, $decoded['gallery'])));
        }

        return [];
    }

    public function setGalleryAttribute($value)
    {
        $raw = $this->attributes['instructor'] ?? $this->instructor ?? null;
        $decoded = !empty($raw) ? (is_string($raw) ? json_decode($raw, true) : (is_array($raw) ? $raw : [])) : [];
        if (!is_array($decoded)) {
            $decoded = [];
        }
        if (!empty($value) && is_array($value)) {
            $compactGallery = array_values(array_filter(array_map(function($path) {
                if (empty($path)) return null;
                return str_replace('bawanytraders/assets/products/', '', $path);
            }, $value)));
            $decoded['gallery'] = $compactGallery;
        } else {
            unset($decoded['gallery']);
        }
        $json = !empty($decoded) ? json_encode($decoded, JSON_UNESCAPED_SLASHES) : null;
        $this->attributes['instructor'] = $json;
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function shoppingCarts()
    {
        return $this->hasMany(ShoppingCart::class, 'course_id');
    }

    public function ratings()
    {
        return $this->morphMany(Rating::class, 'rateable');
    }

    public function scopeActive($query)
    {
        if (Schema::hasColumn('products', 'status')) {
            return $query->where('status', 'active');
        }
        return $query;
    }

    public function scopeStorefront(Builder $query): Builder
    {
        return $query->where('is_free', 0)
            ->where(function ($q) {
                $q->whereNull('slug')
                  ->orWhere(function ($sub) {
                      $sub->where('slug', 'not like', '%islamic%')
                          ->where('slug', 'not like', '%mudarabah%')
                          ->where('slug', 'not like', '%riba%')
                          ->where('slug', 'not like', '%shariah%')
                          ->where('slug', 'not like', '%legal-personality%')
                          ->where('slug', 'not like', '%agency-and-partnership%')
                          ->where('slug', 'not like', '%contracts-and-guarantees%');
                  });
            });
    }

    public function approvedRatings()
    {
        $hasStatus = Schema::hasColumn('ratings', 'status');
        return $this->morphMany(Rating::class, 'rateable')
            ->when($hasStatus, fn($q) => $q->where('status', '!=', 'rejected'))
            ->where(function($q) use ($hasStatus) {
                if ($hasStatus) {
                    $q->where('status', 'approved');
                }
                $q->orWhere('is_approved', true)
                  ->orWhere('show_publicly', true);
            });
    }

    public function getAverageRatingAttribute()
    {
        if (isset($this->attributes['approved_ratings_avg_rating'])) {
            return round((float) $this->attributes['approved_ratings_avg_rating'], 1);
        }
        if ($this->relationLoaded('approvedRatings')) {
            $avg = $this->approvedRatings->avg('rating');
            return $avg ? round((float) $avg, 1) : 0;
        }
        if ($this->relationLoaded('ratings')) {
            $approved = $this->ratings->filter(function($r) {
                return (isset($r->status) && $r->status === 'approved') || !empty($r->is_approved) || !empty($r->show_publicly);
            });
            $avg = $approved->avg('rating');
            return $avg ? round((float) $avg, 1) : 0;
        }

        $avg = $this->approvedRatings()->avg('rating');
        return $avg ? round((float) $avg, 1) : 0;
    }

    public function getRatingCountAttribute()
    {
        if (isset($this->attributes['approved_ratings_count'])) {
            return (int) $this->attributes['approved_ratings_count'];
        }
        if ($this->relationLoaded('approvedRatings')) {
            return $this->approvedRatings->count();
        }
        if ($this->relationLoaded('ratings')) {
            return $this->ratings->filter(function($r) {
                return (isset($r->status) && $r->status === 'approved') || !empty($r->is_approved) || !empty($r->show_publicly);
            })->count();
        }

        return $this->approvedRatings()->count();
    }
}

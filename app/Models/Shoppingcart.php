<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shoppingcart extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $table = 'shoppingcarts'; // Explicit table name if necessary

    protected $fillable = [
        'quantity',
        'course_id',
        'lecture_id',
        'price',
        'user_id',
        'price_type',
        'original_price',
        'discount_amount',
        'discount_reason',
    ];

    /**
     * Relationship: ShoppingCart belongs to a Product.
     */
    public function product()
    {
        return $this->belongsTo(Product::class, 'course_id');
    }

    /**
     * Alias relationship: course() maps to product().
     */
    public function course()
    {
        return $this->product();
    }

    /**
     * Relationship: ShoppingCart belongs to a User.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getItemNameAttribute()
    {
        return $this->product?->name ?? 'Product';
    }

    /**
     * Scope query to cart items only (excluding wishlist items).
     */
    public function scopeCart($query)
    {
        return $query->where(function ($q) {
            $q->whereNull('price_type')
              ->orWhere('price_type', '!=', 'wishlist');
        });
    }

    /**
     * Scope query to wishlist items only.
     */
    public function scopeWishlist($query)
    {
        return $query->where('price_type', 'wishlist');
    }
}

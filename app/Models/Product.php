<?php

namespace App\Models;

use App\Models\Outfit\Outfit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $table = 'products';
    protected $fillable = [
        'title',
        'description',
        'price',
        'quantity',
        'image',
        'category_id',
    ];

    public function getImageUrlAttribute()
    {
        if ($this->attributes['image']) {
            return asset('storage' . $this->attributes['image']);
        }

        return asset('images/default.jpg');
    }

    public function favorites(): HasMany
    {
        return $this->hasMany(Favorite::class, 'product_id', 'id');
    }

    public function cart(): HasMany
    {
        return $this->hasMany(Cart::class, 'product_id', 'id');
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class, 'product_id', 'id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }

    public function outfits(): BelongsToMany
    {
        return $this->belongsToMany(Outfit::class, 'outfit_items')
            ->withPivot(['x', 'y']);
    }
}

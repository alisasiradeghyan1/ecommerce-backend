<?php

namespace App\Models\Outfit;

use App\Models\Product;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OutfitItem extends Model
{
    protected $table = 'outfit_items';
    protected $fillable = [
        'outfit_id',
        'product_id',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}

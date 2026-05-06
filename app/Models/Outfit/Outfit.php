<?php

namespace App\Models\Outfit;

use Illuminate\Database\Eloquent\Model;

class Outfit extends Model
{
    protected $table = 'outfits';
    protected $fillable = [
        'image'
    ];

    public function items()
    {
        return $this->hasMany(OutfitItem::class);
    }

    public function getImageUrlAttribute()
    {
        if ($this->attributes['image']) {
            return asset('storage/' . $this->attributes['image']);
        }

        return asset('images/default.jpg');
    }

}

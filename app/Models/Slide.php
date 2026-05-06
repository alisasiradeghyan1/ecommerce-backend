<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Slide extends Model
{
    use HasFactory;

    protected $table = 'slides';
    protected $fillable = [
        'title',
        'description',
        'image',
        'button_text',
        'button_link',
    ];

    public function getImageUrlAttribute()
    {
        if ($this->attributes['image']) {
            return asset('storage/' . $this->attributes['image']);
        }
        return asset('images/default.jpg');
    }
}

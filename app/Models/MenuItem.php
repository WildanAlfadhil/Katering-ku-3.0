<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    protected $fillable = [
        'category',
        'name',
        'slug',
        'description',
        'price',
        'image_url',
        'rating',
        'is_available',
    ];

    protected $casts = [
        'price' => 'float',
        'rating' => 'float',
        'is_available' => 'boolean',
    ];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $fillable = [
        'name',
        'role',
        'rating',
        'review',
        'avatar_text',
        'is_visible',
    ];

    protected $casts = [
        'rating' => 'float',
        'is_visible' => 'boolean',
    ];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'image',
        'images',
        'price',
        'stock_amount',
        'category',
        'condition',
    ];

    protected $casts = [
        'images' => 'array',
    ];
}

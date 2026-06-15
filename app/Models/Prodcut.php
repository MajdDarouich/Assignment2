<?php

namespace App\Models;

use App\ProductCategory;
use Illuminate\Database\Eloquent\Model;

class Prodcut extends Model
{
    protected $fillable = [
        'name',
        'price',
        'category',
        'description',
    ];

    protected $casts = [
        'category' => ProductCategory::class,
    ];
}

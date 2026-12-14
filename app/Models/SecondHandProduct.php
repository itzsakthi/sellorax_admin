<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SecondHandProduct extends Model
{
    protected $guarded = [];

    protected $table = 'second_hand_products';

    protected $casts = [
        'price' => 'float',
        'stock' => 'integer',
        'images' => 'array',
    ];
}

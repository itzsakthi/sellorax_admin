<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClearanceProduct extends Model
{
    protected $guarded = [];

    protected $casts = [
        'price' => 'float',
        'original_price' => 'float',
        'stock' => 'integer',
        'images' => 'array',
    ];
}

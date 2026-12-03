<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FnbItem extends Model
{
    protected $fillable = [
        'name',
        'category',
        'price',
        'stock',
        'is_available',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'stock' => 'integer',
            'is_available' => 'boolean',
        ];
    }
}

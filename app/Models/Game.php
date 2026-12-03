<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'platform',
        'genre',
        'publisher',
        'release_year',
        'stock_total',
        'stock_available',
        'is_featured',
        'cover_url',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'release_year' => 'integer',
            'stock_total' => 'integer',
            'stock_available' => 'integer',
            'is_featured' => 'boolean',
        ];
    }
}

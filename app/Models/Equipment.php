<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Equipment extends Model
{
    protected $table = 'equipments';

    protected $fillable = [
        'name',
        'category',
        'rental_price',
        'stock',
        'is_active',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'rental_price' => 'integer',
            'stock' => 'integer',
            'is_active' => 'boolean',
        ];
    }
}

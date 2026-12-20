<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Coach extends Model
{
    protected $fillable = [
        'name',
        'certification',
        'specialty',
        'hourly_fee',
        'rating',
        'is_available',
        'bio',
    ];

    protected function casts(): array
    {
        return [
            'hourly_fee' => 'integer',
            'rating' => 'float',
            'is_available' => 'boolean',
        ];
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}

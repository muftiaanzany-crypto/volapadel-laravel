<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OpenMatchPlayer extends Model
{
    protected $fillable = [
        'booking_id',
        'user_id',
        'player_name',
        'player_phone',
        'skill_level',
        'is_host',
    ];

    protected function casts(): array
    {
        return [
            'is_host' => 'boolean',
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

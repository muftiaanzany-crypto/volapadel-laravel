<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Booking extends Model
{
    public const STATUS_META = [
        'pending'   => ['label' => 'Menunggu Bayar', 'tone' => 'amber'],
        'confirmed' => ['label' => 'Terkonfirmasi', 'tone' => 'navy'],
        'playing'   => ['label' => 'Sedang Main', 'tone' => 'orange'],
        'completed' => ['label' => 'Selesai', 'tone' => 'emerald'],
        'cancelled' => ['label' => 'Dibatalkan', 'tone' => 'muted'],
    ];

    protected $fillable = [
        'booking_code',
        'user_id',
        'court_id',
        'coach_id',
        'player_name',
        'player_phone',
        'player_email',
        'booking_date',
        'start_hour',
        'duration_hours',
        'end_hour',
        'is_peak_rate',
        'court_subtotal',
        'equipment_subtotal',
        'coach_subtotal',
        'promo_code',
        'discount_amount',
        'total_price',
        'payment_method',
        'status',
        'checked_in_at',
        'is_open_match',
        'match_level',
        'max_players',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'booking_date' => 'date',
            'start_hour' => 'integer',
            'duration_hours' => 'integer',
            'end_hour' => 'integer',
            'is_peak_rate' => 'boolean',
            'court_subtotal' => 'integer',
            'equipment_subtotal' => 'integer',
            'coach_subtotal' => 'integer',
            'discount_amount' => 'integer',
            'total_price' => 'integer',
            'checked_in_at' => 'datetime',
            'is_open_match' => 'boolean',
            'max_players' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function court(): BelongsTo
    {
        return $this->belongsTo(Court::class);
    }

    public function coach(): BelongsTo
    {
        return $this->belongsTo(Coach::class);
    }

    public function equipments(): HasMany
    {
        return $this->hasMany(BookingEquipment::class);
    }

    public function matchPlayers(): HasMany
    {
        return $this->hasMany(OpenMatchPlayer::class);
    }

    public function getTimeRangeAttribute(): string
    {
        return sprintf('%02d:00 – %02d:00', $this->start_hour, $this->end_hour);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_META[$this->status]['label'] ?? ucfirst($this->status);
    }

    public function getStatusToneAttribute(): string
    {
        return self::STATUS_META[$this->status]['tone'] ?? 'muted';
    }

    public function getSplitPriceAttribute(): int
    {
        $slots = max(1, (int) ($this->max_players ?: 4));
        return (int) ceil($this->total_price / $slots);
    }

    public static function generateCode(string $date): string
    {
        $prefix = 'VP-' . str_replace('-', '', $date) . '-';
        $count = static::where('booking_code', 'like', $prefix . '%')->count() + 1;
        do {
            $code = $prefix . str_pad((string) $count, 3, '0', STR_PAD_LEFT);
            $count++;
        } while (static::where('booking_code', $code)->exists());

        return $code;
    }
}

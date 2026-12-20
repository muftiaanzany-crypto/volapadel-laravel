<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Court extends Model
{
    public const OPEN_HOUR = 6;
    public const CLOSE_HOUR = 22;
    public const PEAK_START_HOUR = 16;

    protected $fillable = [
        'code',
        'name',
        'court_type',
        'surface',
        'base_price',
        'peak_surcharge',
        'status',
        'facilities',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'base_price' => 'integer',
            'peak_surcharge' => 'integer',
        ];
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Daftar fasilitas dalam bentuk array bersih.
     */
    public function getFacilitiesListAttribute(): array
    {
        if (! $this->facilities) {
            return [];
        }

        return array_values(array_filter(array_map('trim', explode(',', $this->facilities))));
    }

    /**
     * Hitung biaya sewa lapangan berdasarkan tanggal, jam mulai, dan durasi (peak vs off-peak).
     */
    public function calculateCourtCost(string $date, int $startHour, int $durationHours): array
    {
        $carbonDate = Carbon::parse($date);
        $isWeekend = $carbonDate->isWeekend();
        $subtotal = 0;
        $hasPeak = false;

        for ($i = 0; $i < $durationHours; $i++) {
            $hour = $startHour + $i;
            $hourIsPeak = $isWeekend || $hour >= self::PEAK_START_HOUR;
            if ($hourIsPeak) {
                $hasPeak = true;
                $subtotal += ($this->base_price + $this->peak_surcharge);
            } else {
                $subtotal += $this->base_price;
            }
        }

        return [
            'subtotal' => $subtotal,
            'is_peak_rate' => $hasPeak,
        ];
    }

    /**
     * Daftar jam yang sudah terpakai (terbooking aktif) pada tanggal tertentu.
     */
    public function bookedHoursForDate(string $date, ?int $ignoreBookingId = null): array
    {
        $query = $this->bookings()
            ->whereDate('booking_date', $date)
            ->whereNotIn('status', ['cancelled']);

        if ($ignoreBookingId) {
            $query->where('id', '!=', $ignoreBookingId);
        }

        $hours = [];
        foreach ($query->get(['start_hour', 'end_hour']) as $booking) {
            for ($h = (int) $booking->start_hour; $h < (int) $booking->end_hour; $h++) {
                $hours[] = $h;
            }
        }

        return array_values(array_unique($hours));
    }

    /**
     * Cek apakah rentang jam [startHour, startHour + durationHours) bebas bentrok.
     */
    public function hasConflict(string $date, int $startHour, int $durationHours, ?int $ignoreBookingId = null): bool
    {
        $booked = $this->bookedHoursForDate($date, $ignoreBookingId);
        for ($i = 0; $i < $durationHours; $i++) {
            if (in_array($startHour + $i, $booked, true)) {
                return true;
            }
        }

        return false;
    }
}

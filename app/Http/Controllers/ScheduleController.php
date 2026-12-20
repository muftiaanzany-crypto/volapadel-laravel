<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Court;
use App\Models\PromoCode;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    public function index(Request $request): View
    {
        $selectedDate = $request->query('date', Carbon::today()->format('Y-m-d'));
        try {
            $carbonDate = Carbon::parse($selectedDate);
            $selectedDate = $carbonDate->format('Y-m-d');
        } catch (\Throwable) {
            $carbonDate = Carbon::today();
            $selectedDate = $carbonDate->format('Y-m-d');
        }

        $courts = Court::where('status', 'active')->orderBy('code')->get();
        $hours = range(Court::OPEN_HOUR, Court::CLOSE_HOUR - 1);

        $bookings = Booking::with(['court', 'matchPlayers'])
            ->whereDate('booking_date', $selectedDate)
            ->where('status', '!=', 'cancelled')
            ->get();

        // Map [court_id][hour] => Booking
        $slotMap = [];
        foreach ($bookings as $booking) {
            for ($h = $booking->start_hour; $h < $booking->end_hour; $h++) {
                $slotMap[$booking->court_id][$h] = $booking;
            }
        }

        // Quick 7-day selector pills
        $quickDates = [];
        for ($i = 0; $i < 7; $i++) {
            $d = Carbon::today()->addDays($i);
            $quickDates[] = [
                'date' => $d->format('Y-m-d'),
                'day' => $d->translatedFormat('D'),
                'num' => $d->format('d'),
                'month' => $d->translatedFormat('M'),
                'isWeekend' => $d->isWeekend(),
            ];
        }

        $isWeekend = $carbonDate->isWeekend();

        return view('schedule.index', compact(
            'selectedDate',
            'carbonDate',
            'courts',
            'hours',
            'slotMap',
            'quickDates',
            'isWeekend'
        ));
    }

    public function slotsJson(Request $request): JsonResponse
    {
        $courtId = (int) $request->query('court_id');
        $date = $request->query('date', Carbon::today()->format('Y-m-d'));
        $ignoreId = $request->query('ignore_id') ? (int) $request->query('ignore_id') : null;

        $court = Court::find($courtId);
        if (! $court) {
            return response()->json(['error' => 'Lapangan tidak ditemukan'], 404);
        }

        $carbonDate = Carbon::parse($date);
        $bookedHours = $court->bookedHoursForDate($carbonDate->format('Y-m-d'), $ignoreId);

        return response()->json([
            'court_id' => $court->id,
            'court_name' => $court->name,
            'base_price' => $court->base_price,
            'peak_surcharge' => $court->peak_surcharge,
            'is_weekend' => $carbonDate->isWeekend(),
            'peak_start_hour' => Court::PEAK_START_HOUR,
            'booked_hours' => $bookedHours,
        ]);
    }

    public function validatePromo(Request $request): JsonResponse
    {
        $code = strtoupper(trim((string) $request->query('code', '')));
        $subtotal = max(0, (int) $request->query('subtotal', 0));

        if ($code === '') {
            return response()->json(['valid' => false, 'message' => 'Masukkan kode promo.']);
        }

        $promo = PromoCode::where('code', $code)->where('is_active', true)->first();
        if (! $promo) {
            return response()->json(['valid' => false, 'message' => 'Kode promo tidak ditemukan atau sudah nonaktif.']);
        }

        if ($subtotal < $promo->min_subtotal) {
            return response()->json([
                'valid' => false,
                'message' => 'Minimal transaksi Rp ' . number_format($promo->min_subtotal, 0, ',', '.') . ' untuk promo ini.',
            ]);
        }

        $discount = $promo->calculateDiscount($subtotal);

        return response()->json([
            'valid' => true,
            'code' => $promo->code,
            'label' => $promo->label,
            'discount' => $discount,
            'message' => $promo->label . ' diterapkan (-Rp ' . number_format($discount, 0, ',', '.') . ')',
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Coach;
use App\Models\Court;
use App\Models\PromoCode;
use Carbon\Carbon;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $today = Carbon::today()->format('Y-m-d');
        $courts = Court::where('status', 'active')->orderBy('code')->get();
        $totalSlotsPerCourt = Court::CLOSE_HOUR - Court::OPEN_HOUR;

        $courtAvailability = [];
        $totalFreeToday = 0;

        foreach ($courts as $court) {
            $booked = $court->bookedHoursForDate($today);
            $free = max(0, $totalSlotsPerCourt - count($booked));
            $courtAvailability[$court->id] = [
                'booked' => count($booked),
                'free' => $free,
                'total' => $totalSlotsPerCourt,
            ];
            $totalFreeToday += $free;
        }

        $openMatches = Booking::with(['court', 'matchPlayers'])
            ->where('is_open_match', true)
            ->whereNotIn('status', ['cancelled', 'completed'])
            ->whereDate('booking_date', '>=', $today)
            ->orderBy('booking_date')
            ->orderBy('start_hour')
            ->limit(3)
            ->get();

        $coaches = Coach::where('is_available', true)->orderByDesc('rating')->limit(3)->get();
        $promos = PromoCode::where('is_active', true)->get();

        return view('home', compact(
            'courts',
            'courtAvailability',
            'totalFreeToday',
            'openMatches',
            'coaches',
            'promos',
            'today'
        ));
    }
}

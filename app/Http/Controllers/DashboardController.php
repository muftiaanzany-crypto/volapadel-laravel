<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Court;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        $today = Carbon::today()->format('Y-m-d');
        $activeCourts = Court::where('status', 'active')->orderBy('code')->get();

        if ($user->isAdmin()) {
            $todayBookings = Booking::with(['court', 'coach'])
                ->whereDate('booking_date', $today)
                ->where('status', '!=', 'cancelled')
                ->orderBy('start_hour')
                ->get();

            $totalBookedHoursToday = $todayBookings->sum('duration_hours');
            $totalPossibleHours = max(1, $activeCourts->count() * (Court::CLOSE_HOUR - Court::OPEN_HOUR));
            $occupancyPct = (int) round(($totalBookedHoursToday / $totalPossibleHours) * 100);

            $confirmedRevenue = Booking::whereIn('status', ['confirmed', 'playing', 'completed'])
                ->sum('total_price');

            $pendingCount = Booking::where('status', 'pending')->count();
            $openMatchCount = Booking::where('is_open_match', true)
                ->whereNotIn('status', ['cancelled', 'completed'])
                ->whereDate('booking_date', '>=', $today)
                ->count();

            // Breakdown revenue & hours per court
            $courtStats = $activeCourts->map(function (Court $court) {
                $bookings = $court->bookings()->where('status', '!=', 'cancelled')->get();
                return [
                    'court' => $court,
                    'count' => $bookings->count(),
                    'hours' => $bookings->sum('duration_hours'),
                    'revenue' => $bookings->whereIn('status', ['confirmed', 'playing', 'completed'])->sum('total_price'),
                ];
            });
            $maxRevenue = max(1, (int) $courtStats->max('revenue'));

            $recentBookings = Booking::with(['court', 'coach', 'matchPlayers'])
                ->orderByDesc('created_at')
                ->limit(6)
                ->get();

            return view('dashboard', [
                'isAdmin' => true,
                'today' => $today,
                'todayBookings' => $todayBookings,
                'occupancyPct' => $occupancyPct,
                'confirmedRevenue' => $confirmedRevenue,
                'pendingCount' => $pendingCount,
                'openMatchCount' => $openMatchCount,
                'courtStats' => $courtStats,
                'maxRevenue' => $maxRevenue,
                'recentBookings' => $recentBookings,
            ]);
        }

        // Player Dashboard
        $myBookings = Booking::with(['court', 'coach', 'equipments.equipment', 'matchPlayers'])
            ->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                    ->orWhereHas('matchPlayers', fn ($mp) => $mp->where('user_id', $user->id));
            })
            ->orderByDesc('booking_date')
            ->orderByDesc('start_hour')
            ->get();

        $upcomingBookings = $myBookings
            ->where('status', '!=', 'cancelled')
            ->filter(fn (Booking $b) => $b->booking_date->format('Y-m-d') >= $today);

        $recommendedMatches = Booking::with(['court', 'matchPlayers'])
            ->where('is_open_match', true)
            ->whereNotIn('status', ['cancelled', 'completed'])
            ->whereDate('booking_date', '>=', $today)
            ->orderBy('booking_date')
            ->orderBy('start_hour')
            ->limit(4)
            ->get();

        return view('dashboard', [
            'isAdmin' => false,
            'today' => $today,
            'myBookings' => $myBookings,
            'upcomingBookings' => $upcomingBookings,
            'recommendedMatches' => $recommendedMatches,
            'activeCourtsCount' => $activeCourts->count(),
        ]);
    }
}

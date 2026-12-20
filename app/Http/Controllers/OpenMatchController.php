<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\OpenMatchPlayer;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class OpenMatchController extends Controller
{
    public function index(Request $request): View
    {
        $today = Carbon::today()->format('Y-m-d');
        $level = $request->query('level', '');

        $query = Booking::with(['court', 'matchPlayers'])
            ->where('is_open_match', true)
            ->whereNotIn('status', ['cancelled', 'completed'])
            ->whereDate('booking_date', '>=', $today);

        if ($level !== '') {
            $query->where('match_level', $level);
        }

        $matches = $query->orderBy('booking_date')
            ->orderBy('start_hour')
            ->get();

        return view('open-matches.index', compact('matches', 'level'));
    }

    public function join(int $id): RedirectResponse
    {
        $user = Auth::user();
        $booking = Booking::with('matchPlayers')->findOrFail($id);

        if (! $booking->is_open_match || in_array($booking->status, ['cancelled', 'completed'], true)) {
            return back()->with('error', 'Open Match ini sudah tidak tersedia.');
        }

        if ($booking->matchPlayers->contains('user_id', $user->id)) {
            return back()->with('error', 'Anda sudah terdaftar dalam Open Match ini.');
        }

        if ($booking->matchPlayers->count() >= $booking->max_players) {
            return back()->with('error', 'Maaf, kuota 4 pemain untuk match ini sudah penuh.');
        }

        OpenMatchPlayer::create([
            'booking_id' => $booking->id,
            'user_id' => $user->id,
            'player_name' => $user->name,
            'player_phone' => $user->phone,
            'skill_level' => $user->skill_level ?? 'Intermediate',
            'is_host' => false,
        ]);

        $user->increment('loyalty_points', 30);

        return back()->with('success', 'Berhasil bergabung ke Open Match di ' . $booking->court->name . '! (+30 Poin Loyalitas)');
    }

    public function leave(int $id): RedirectResponse
    {
        $user = Auth::user();
        $booking = Booking::with('matchPlayers')->findOrFail($id);

        $slot = $booking->matchPlayers->firstWhere('user_id', $user->id);
        if (! $slot) {
            return back()->with('error', 'Anda tidak terdaftar dalam match ini.');
        }

        if ($slot->is_host) {
            return back()->with('error', 'Host tidak dapat keluar dari match sendiri. Kelola melalui halaman reservasi.');
        }

        $slot->delete();

        return back()->with('success', 'Anda telah keluar dari Open Match tersebut.');
    }
}

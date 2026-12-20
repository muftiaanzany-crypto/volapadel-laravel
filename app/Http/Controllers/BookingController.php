<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\BookingEquipment;
use App\Models\Coach;
use App\Models\Court;
use App\Models\Equipment;
use App\Models\OpenMatchPlayer;
use App\Models\PromoCode;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();
        $query = Booking::with(['court', 'coach', 'equipments.equipment', 'matchPlayers']);

        if (! $user->isAdmin()) {
            $query->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                    ->orWhereHas('matchPlayers', fn ($mp) => $mp->where('user_id', $user->id));
            });
        }

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('booking_code', 'like', "%{$search}%")
                    ->orWhere('player_name', 'like', "%{$search}%")
                    ->orWhere('player_email', 'like', "%{$search}%");
            });
        }

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        if ($courtId = $request->query('court_id')) {
            $query->where('court_id', $courtId);
        }

        if ($date = $request->query('date')) {
            $query->whereDate('booking_date', $date);
        }

        $bookings = $query->orderByDesc('booking_date')
            ->orderByDesc('start_hour')
            ->paginate(12)
            ->withQueryString();

        $courts = Court::orderBy('code')->get();

        return view('bookings.index', compact('bookings', 'courts'));
    }

    public function create(Request $request): View
    {
        $courts = Court::where('status', 'active')->orderBy('code')->get();
        $equipments = Equipment::where('is_active', true)->orderBy('category')->orderBy('name')->get();
        $coaches = Coach::where('is_available', true)->orderByDesc('rating')->get();
        $promos = PromoCode::where('is_active', true)->get();

        $selectedCourtId = (int) $request->query('court_id', $courts->first()?->id ?? 0);
        $selectedDate = $request->query('date', Carbon::today()->format('Y-m-d'));
        $selectedHour = (int) $request->query('start_hour', 16);
        if ($selectedHour < Court::OPEN_HOUR || $selectedHour >= Court::CLOSE_HOUR) {
            $selectedHour = 16;
        }

        $hours = range(Court::OPEN_HOUR, Court::CLOSE_HOUR - 1);

        return view('bookings.create', compact(
            'courts',
            'equipments',
            'coaches',
            'promos',
            'selectedCourtId',
            'selectedDate',
            'selectedHour',
            'hours'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'court_id' => ['required', 'exists:courts,id'],
            'booking_date' => ['required', 'date'],
            'start_hour' => ['required', 'integer', 'min:' . Court::OPEN_HOUR, 'max:' . (Court::CLOSE_HOUR - 1)],
            'duration_hours' => ['required', 'integer', 'min:1', 'max:4'],
            'player_name' => ['required', 'string', 'max:120'],
            'player_phone' => ['required', 'string', 'max:30'],
            'player_email' => ['required', 'email', 'max:120'],
            'coach_id' => ['nullable', 'exists:coaches,id'],
            'payment_method' => ['required', 'in:QRIS,Transfer Bank,Bayar di Lokasi'],
            'promo_code' => ['nullable', 'string', 'max:30'],
            'is_open_match' => ['nullable', 'boolean'],
            'match_level' => ['nullable', 'in:Beginner,Intermediate,Advanced,Pro'],
            'notes' => ['nullable', 'string', 'max:500'],
            'equipments' => ['nullable', 'array'],
            'equipments.*' => ['nullable', 'integer', 'min:0', 'max:10'],
        ], [
            'court_id.required' => 'Pilih lapangan padel terlebih dahulu.',
            'booking_date.required' => 'Tanggal main wajib diisi.',
            'start_hour.required' => 'Pilih jam mulai bermain.',
        ]);

        $court = Court::findOrFail($validated['court_id']);
        if ($court->status !== 'active') {
            return back()->withErrors(['court_id' => 'Lapangan ini sedang dalam masa maintenance.'])->withInput();
        }

        $startHour = (int) $validated['start_hour'];
        $duration = (int) $validated['duration_hours'];
        $endHour = $startHour + $duration;

        if ($endHour > Court::CLOSE_HOUR) {
            return back()->withErrors([
                'duration_hours' => 'Durasi melewati jam tutup klub (' . Court::CLOSE_HOUR . ':00).',
            ])->withInput();
        }

        $dateStr = Carbon::parse($validated['booking_date'])->format('Y-m-d');
        if ($court->hasConflict($dateStr, $startHour, $duration)) {
            return back()->withErrors([
                'start_hour' => 'Slot jam tersebut sudah terisi pada ' . $court->name . '. Silakan pilih jam lain.',
            ])->withInput();
        }

        // Hitung biaya lapangan
        $courtCalc = $court->calculateCourtCost($dateStr, $startHour, $duration);
        $courtSubtotal = $courtCalc['subtotal'];

        // Hitung biaya sewa perlengkapan
        $equipmentSubtotal = 0;
        $equipmentItems = [];
        $rawEquipments = $validated['equipments'] ?? [];
        foreach ($rawEquipments as $eqId => $qty) {
            $qty = (int) $qty;
            if ($qty > 0) {
                $eq = Equipment::where('id', $eqId)->where('is_active', true)->first();
                if ($eq) {
                    $sub = $eq->rental_price * $qty;
                    $equipmentSubtotal += $sub;
                    $equipmentItems[] = [
                        'equipment_id' => $eq->id,
                        'quantity' => $qty,
                        'unit_price' => $eq->rental_price,
                        'subtotal' => $sub,
                    ];
                }
            }
        }

        // Hitung biaya pelatih
        $coachSubtotal = 0;
        $coachId = $validated['coach_id'] ?? null;
        if ($coachId) {
            $coach = Coach::find($coachId);
            if ($coach) {
                $coachSubtotal = $coach->hourly_fee * $duration;
            }
        }

        $grossSubtotal = $courtSubtotal + $equipmentSubtotal + $coachSubtotal;

        // Validasi promo
        $promoCodeUsed = null;
        $discountAmount = 0;
        $inputPromo = strtoupper(trim((string) ($validated['promo_code'] ?? '')));
        if ($inputPromo !== '') {
            $promo = PromoCode::where('code', $inputPromo)->where('is_active', true)->first();
            if ($promo) {
                $discount = $promo->calculateDiscount($grossSubtotal);
                if ($discount > 0) {
                    $promoCodeUsed = $promo->code;
                    $discountAmount = $discount;
                }
            }
        }

        $totalPrice = max(0, $grossSubtotal - $discountAmount);
        $isOpenMatch = $request->boolean('is_open_match');
        $matchLevel = $isOpenMatch ? ($validated['match_level'] ?? Auth::user()->skill_level ?? 'Intermediate') : null;

        // Jika QRIS atau Admin buat langsung -> confirmed; Bayar di Lokasi -> pending
        $initialStatus = ($validated['payment_method'] === 'QRIS') ? 'confirmed' : 'pending';

        $booking = DB::transaction(function () use (
            $dateStr,
            $court,
            $coachId,
            $validated,
            $startHour,
            $duration,
            $endHour,
            $courtCalc,
            $courtSubtotal,
            $equipmentSubtotal,
            $coachSubtotal,
            $promoCodeUsed,
            $discountAmount,
            $totalPrice,
            $initialStatus,
            $isOpenMatch,
            $matchLevel,
            $equipmentItems
        ) {
            $booking = Booking::create([
                'booking_code' => Booking::generateCode($dateStr),
                'user_id' => Auth::id(),
                'court_id' => $court->id,
                'coach_id' => $coachId,
                'player_name' => $validated['player_name'],
                'player_phone' => $validated['player_phone'],
                'player_email' => $validated['player_email'],
                'booking_date' => $dateStr,
                'start_hour' => $startHour,
                'duration_hours' => $duration,
                'end_hour' => $endHour,
                'is_peak_rate' => $courtCalc['is_peak_rate'],
                'court_subtotal' => $courtSubtotal,
                'equipment_subtotal' => $equipmentSubtotal,
                'coach_subtotal' => $coachSubtotal,
                'promo_code' => $promoCodeUsed,
                'discount_amount' => $discountAmount,
                'total_price' => $totalPrice,
                'payment_method' => $validated['payment_method'],
                'status' => $initialStatus,
                'is_open_match' => $isOpenMatch,
                'match_level' => $matchLevel,
                'max_players' => 4,
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($equipmentItems as $item) {
                BookingEquipment::create(array_merge($item, ['booking_id' => $booking->id]));
            }

            if ($isOpenMatch) {
                OpenMatchPlayer::create([
                    'booking_id' => $booking->id,
                    'user_id' => Auth::id(),
                    'player_name' => $validated['player_name'],
                    'player_phone' => $validated['player_phone'],
                    'skill_level' => $matchLevel ?? 'Intermediate',
                    'is_host' => true,
                ]);
            }

            // Reward poin loyalitas
            if (Auth::check()) {
                Auth::user()->increment('loyalty_points', 50 * $duration);
            }

            return $booking;
        });

        return redirect()->route('bookings.show', $booking->id)
            ->with('success', 'Reservasi ' . $booking->booking_code . ' berhasil dibuat! Court Pass siap digunakan.');
    }

    public function show(int $id): View
    {
        $booking = Booking::with(['court', 'coach', 'equipments.equipment', 'matchPlayers', 'user'])->findOrFail($id);
        $this->authorizeBookingView($booking);

        return view('bookings.show', compact('booking'));
    }

    public function edit(int $id): View
    {
        $booking = Booking::with(['court', 'coach', 'equipments'])->findOrFail($id);
        $this->authorizeBookingManage($booking);

        $courts = Court::where('status', 'active')->orderBy('code')->get();
        $coaches = Coach::where('is_available', true)->orderByDesc('rating')->get();
        $hours = range(Court::OPEN_HOUR, Court::CLOSE_HOUR - 1);

        return view('bookings.edit', compact('booking', 'courts', 'coaches', 'hours'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $booking = Booking::findOrFail($id);
        $this->authorizeBookingManage($booking);

        $validated = $request->validate([
            'court_id' => ['required', 'exists:courts,id'],
            'booking_date' => ['required', 'date'],
            'start_hour' => ['required', 'integer', 'min:' . Court::OPEN_HOUR, 'max:' . (Court::CLOSE_HOUR - 1)],
            'duration_hours' => ['required', 'integer', 'min:1', 'max:4'],
            'player_name' => ['required', 'string', 'max:120'],
            'player_phone' => ['required', 'string', 'max:30'],
            'player_email' => ['required', 'email', 'max:120'],
            'coach_id' => ['nullable', 'exists:coaches,id'],
            'status' => ['required', 'in:pending,confirmed,playing,completed,cancelled'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $court = Court::findOrFail($validated['court_id']);
        $startHour = (int) $validated['start_hour'];
        $duration = (int) $validated['duration_hours'];
        $endHour = $startHour + $duration;

        if ($endHour > Court::CLOSE_HOUR) {
            return back()->withErrors(['duration_hours' => 'Durasi melewati jam tutup klub.'])->withInput();
        }

        $dateStr = Carbon::parse($validated['booking_date'])->format('Y-m-d');
        if ($validated['status'] !== 'cancelled' && $court->hasConflict($dateStr, $startHour, $duration, $booking->id)) {
            return back()->withErrors(['start_hour' => 'Jadwal bentrok dengan reservasi lain di lapangan ini.'])->withInput();
        }

        $courtCalc = $court->calculateCourtCost($dateStr, $startHour, $duration);
        $coachSubtotal = 0;
        if (! empty($validated['coach_id'])) {
            $coach = Coach::find($validated['coach_id']);
            $coachSubtotal = $coach ? ($coach->hourly_fee * $duration) : 0;
        }

        $gross = $courtCalc['subtotal'] + $booking->equipment_subtotal + $coachSubtotal;
        $totalPrice = max(0, $gross - $booking->discount_amount);

        $booking->update([
            'court_id' => $court->id,
            'coach_id' => $validated['coach_id'] ?? null,
            'player_name' => $validated['player_name'],
            'player_phone' => $validated['player_phone'],
            'player_email' => $validated['player_email'],
            'booking_date' => $dateStr,
            'start_hour' => $startHour,
            'duration_hours' => $duration,
            'end_hour' => $endHour,
            'is_peak_rate' => $courtCalc['is_peak_rate'],
            'court_subtotal' => $courtCalc['subtotal'],
            'coach_subtotal' => $coachSubtotal,
            'total_price' => $totalPrice,
            'status' => $validated['status'],
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->route('bookings.show', $booking->id)
            ->with('success', 'Reservasi ' . $booking->booking_code . ' berhasil diperbarui.');
    }

    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        $booking = Booking::findOrFail($id);
        $this->authorizeBookingManage($booking);

        $validated = $request->validate([
            'status' => ['required', 'in:pending,confirmed,playing,completed,cancelled'],
        ]);

        $updates = ['status' => $validated['status']];
        if ($validated['status'] === 'playing' && ! $booking->checked_in_at) {
            $updates['checked_in_at'] = now();
        }

        $booking->update($updates);

        return back()->with('success', 'Status reservasi ' . $booking->booking_code . ' diubah menjadi ' . $booking->fresh()->status_label . '.');
    }

    public function checkin(int $id): RedirectResponse
    {
        $booking = Booking::findOrFail($id);
        $this->authorizeBookingManage($booking);

        if ($booking->status === 'cancelled') {
            return back()->with('error', 'Reservasi yang dibatalkan tidak bisa check-in.');
        }

        $booking->update([
            'status' => 'playing',
            'checked_in_at' => now(),
        ]);

        return back()->with('success', 'Check-in berhasil! Selamat bermain di ' . $booking->court->name . '.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $booking = Booking::findOrFail($id);
        $this->authorizeBookingManage($booking);

        $code = $booking->booking_code;
        $booking->delete();

        return redirect()->route('bookings.index')
            ->with('success', 'Data reservasi ' . $code . ' berhasil dihapus.');
    }

    private function authorizeBookingView(Booking $booking): void
    {
        $user = Auth::user();
        if ($user->isAdmin() || $booking->user_id === $user->id || $booking->is_open_match) {
            return;
        }
        if ($booking->matchPlayers()->where('user_id', $user->id)->exists()) {
            return;
        }
        abort(403, 'Anda tidak memiliki akses ke reservasi ini.');
    }

    private function authorizeBookingManage(Booking $booking): void
    {
        $user = Auth::user();
        if ($user->isAdmin() || $booking->user_id === $user->id) {
            return;
        }
        abort(403, 'Anda tidak memiliki izin mengubah reservasi ini.');
    }
}

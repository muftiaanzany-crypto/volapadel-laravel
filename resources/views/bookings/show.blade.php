@extends('layouts.app')
@section('title', 'Court Pass ' . $booking->booking_code)

@section('content')
<main class="vp-container vp-main">
    <div class="vp-no-print" style="max-width:780px; margin:0 auto 18px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
        <a href="{{ route('bookings.index') }}" class="vp-btn vp-btn-outline vp-btn-sm">&larr; Kembali ke Reservasi</a>
        <div style="display:flex; gap:8px; flex-wrap:wrap;">
            @if ((Auth::user()->isAdmin() || $booking->user_id === Auth::id()) && in_array($booking->status, ['pending', 'confirmed'], true))
                <form method="POST" action="{{ route('bookings.checkin', $booking->id) }}" style="margin:0;">
                    @csrf
                    <button type="submit" class="vp-btn vp-btn-navy vp-btn-sm">Check-in Sekarang</button>
                </form>
            @endif
            <button type="button" onclick="window.print()" class="vp-btn vp-btn-orange vp-btn-sm">Cetak Court Pass</button>
        </div>
    </div>

    <div class="vp-pass">
        <div class="vp-pass-head">
            <div style="display:flex; align-items:center; gap:14px;">
                <img src="{{ asset('images/padel-logo.svg') }}" alt="VolaPadel" style="width:48px; height:48px;">
                <div>
                    <div style="font-size:0.72rem; letter-spacing:0.1em; text-transform:uppercase; color:#FFAD87; font-weight:700;">VolaPadel Court Pass</div>
                    <h1 style="margin:2px 0 0; font-size:1.35rem; font-weight:800;">{{ $booking->court->name }}</h1>
                </div>
            </div>
            <div style="text-align:right;">
                <span class="vp-badge vp-badge-{{ $booking->status_tone }}">{{ $booking->status_label }}</span>
                <div class="vp-mono" style="margin-top:6px; font-weight:700; font-size:0.95rem;">{{ $booking->booking_code }}</div>
            </div>
        </div>

        <div class="vp-pass-body">
            <div class="vp-pass-grid">
                <div>
                    <div style="font-size:0.72rem; text-transform:uppercase; color:var(--vp-text-light); font-weight:700;">Nama Pemesan</div>
                    <div style="font-weight:800; color:var(--vp-navy); margin-top:2px;">{{ $booking->player_name }}</div>
                    <div style="font-size:0.8rem; color:var(--vp-text-muted);">{{ $booking->player_phone }}</div>
                </div>
                <div>
                    <div style="font-size:0.72rem; text-transform:uppercase; color:var(--vp-text-light); font-weight:700;">Tanggal &amp; Jam</div>
                    <div style="font-weight:800; color:var(--vp-navy); margin-top:2px;">{{ $booking->booking_date->translatedFormat('d F Y') }}</div>
                    <div style="font-size:0.82rem; color:var(--vp-orange); font-weight:700;">{{ $booking->time_range }} WIB ({{ $booking->duration_hours }} Jam)</div>
                </div>
                <div>
                    <div style="font-size:0.72rem; text-transform:uppercase; color:var(--vp-text-light); font-weight:700;">Pembayaran</div>
                    <div style="font-weight:800; color:var(--vp-navy); margin-top:2px;">{{ $booking->payment_method }}</div>
                    <div style="font-size:0.8rem; color:var(--vp-text-muted);">{{ $booking->is_peak_rate ? 'Termasuk Tarif Peak' : 'Tarif Off-Peak' }}</div>
                </div>
            </div>

            <div style="margin-bottom:20px;">
                <h2 style="margin:0 0 10px; font-size:0.95rem; color:var(--vp-navy);">Rincian Biaya</h2>
                <div style="display:flex; justify-content:space-between; padding:6px 0; font-size:0.88rem;">
                    <span>Sewa Lapangan ({{ $booking->court->code }} · {{ $booking->duration_hours }} jam)</span>
                    <strong>Rp {{ number_format($booking->court_subtotal, 0, ',', '.') }}</strong>
                </div>
                @if ($booking->coach)
                    <div style="display:flex; justify-content:space-between; padding:6px 0; font-size:0.88rem;">
                        <span>Pelatih: {{ $booking->coach->name }}</span>
                        <strong>Rp {{ number_format($booking->coach_subtotal, 0, ',', '.') }}</strong>
                    </div>
                @endif
                @foreach ($booking->equipments as $item)
                    <div style="display:flex; justify-content:space-between; padding:6px 0; font-size:0.88rem;">
                        <span>{{ $item->equipment->name }} &times; {{ $item->quantity }}</span>
                        <strong>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</strong>
                    </div>
                @endforeach
                @if ($booking->discount_amount > 0)
                    <div style="display:flex; justify-content:space-between; padding:6px 0; font-size:0.88rem; color:var(--vp-emerald);">
                        <span>Diskon Promo ({{ $booking->promo_code }})</span>
                        <strong>-Rp {{ number_format($booking->discount_amount, 0, ',', '.') }}</strong>
                    </div>
                @endif
                <div style="display:flex; justify-content:space-between; padding-top:12px; margin-top:8px; border-top:1px solid var(--vp-border); font-size:1.08rem;">
                    <strong style="color:var(--vp-navy);">Total Pembayaran</strong>
                    <strong style="color:var(--vp-orange);">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</strong>
                </div>
                <div style="text-align:right; font-size:0.8rem; color:var(--vp-text-muted); margin-top:4px;">
                    Estimasi Split Bill (4 pemain): <strong>Rp {{ number_format($booking->split_price, 0, ',', '.') }} / orang</strong>
                </div>
            </div>

            @if ($booking->is_open_match)
                <div style="background:var(--vp-navy-soft); border-radius:12px; padding:14px 16px; margin-bottom:20px;">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
                        <strong style="color:var(--vp-navy); font-size:0.9rem;">Roster Open Match ({{ $booking->match_level }})</strong>
                        <span class="vp-badge vp-badge-orange">{{ $booking->matchPlayers->count() }}/{{ $booking->max_players }} Pemain</span>
                    </div>
                    <div style="display:flex; flex-wrap:wrap; gap:8px;">
                        @foreach ($booking->matchPlayers as $mp)
                            <span class="vp-chip" style="background:#fff;">
                                {{ $mp->player_name }} ({{ $mp->skill_level }}) @if($mp->is_host) · Host @endif
                            </span>
                        @endforeach
                    </div>
                </div>
            @endif

            @if ($booking->checked_in_at)
                <div style="font-size:0.82rem; color:var(--vp-emerald); font-weight:700; margin-bottom:16px;">
                    &#10003; Check-in terverifikasi pada {{ $booking->checked_in_at->translatedFormat('d M Y, H:i') }} WIB
                </div>
            @endif

            <div class="vp-barcode" aria-hidden="true"></div>
            <div style="display:flex; justify-content:space-between; margin-top:8px; font-size:0.75rem; color:var(--vp-text-light);" class="vp-mono">
                <span>Tunjukkan Court Pass ini di meja resepsionis</span>
                <span>{{ $booking->booking_code }}</span>
            </div>
        </div>
    </div>

    @if (Auth::user()->isAdmin() || $booking->user_id === Auth::id())
        <div class="vp-card vp-no-print" style="max-width:780px; margin:20px auto 0; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
            <form method="POST" action="{{ route('bookings.status', $booking->id) }}" style="display:flex; gap:8px; align-items:center; margin:0;">
                @csrf @method('PATCH')
                <select name="status" class="vp-select" style="width:auto;">
                    @foreach (\App\Models\Booking::STATUS_META as $k => $m)
                        <option value="{{ $k }}" {{ $booking->status === $k ? 'selected' : '' }}>{{ $m['label'] }}</option>
                    @endforeach
                </select>
                <button type="submit" class="vp-btn vp-btn-navy vp-btn-sm">Update Status</button>
            </form>
            <div style="display:flex; gap:8px;">
                <a href="{{ route('bookings.edit', $booking->id) }}" class="vp-btn vp-btn-outline vp-btn-sm">Edit Jadwal</a>
                <form method="POST" action="{{ route('bookings.destroy', $booking->id) }}" onsubmit="return confirm('Hapus reservasi ini?');" style="margin:0;">
                    @csrf @method('DELETE')
                    <button type="submit" class="vp-btn vp-btn-danger vp-btn-sm">Hapus</button>
                </form>
            </div>
        </div>
    @endif
</main>
@endsection

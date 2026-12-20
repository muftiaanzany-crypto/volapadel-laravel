@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<main class="vp-container vp-main">
    <div class="vp-page-head">
        <div>
            <h1 class="vp-page-title">
                @if ($isAdmin)
                    Dashboard Klub VolaPadel
                @else
                    Halo, {{ Str::before(Auth::user()->name, ' ') }}!
                @endif
            </h1>
            <p class="vp-page-sub">
                @if ($isAdmin)
                    Ringkasan okupansi lapangan, pendapatan terkonfirmasi, dan reservasi hari ini ({{ \Carbon\Carbon::parse($today)->translatedFormat('d M Y') }}).
                @else
                    Level <strong style="color:var(--vp-orange);">{{ Auth::user()->skill_level }}</strong> · Pantau jadwal bermain &amp; poin loyalitas Anda.
                @endif
            </p>
        </div>
        <div style="display:flex; gap:10px; flex-wrap:wrap;">
            <a href="{{ route('schedule.index') }}" class="vp-btn vp-btn-outline">Jadwal Live</a>
            <a href="{{ route('bookings.create') }}" class="vp-btn vp-btn-orange">+ Booking Baru</a>
        </div>
    </div>

    @if ($isAdmin)
        <div class="vp-grid-4" style="margin-bottom:24px;">
            <div class="vp-stat">
                <span class="vp-stat-label">Pendapatan Terkonfirmasi</span>
                <span class="vp-stat-value is-orange">Rp {{ number_format($confirmedRevenue, 0, ',', '.') }}</span>
                <span class="vp-stat-meta">Confirmed, Playing &amp; Selesai</span>
            </div>
            <div class="vp-stat">
                <span class="vp-stat-label">Okupansi Hari Ini</span>
                <span class="vp-stat-value">{{ $occupancyPct }}%</span>
                <span class="vp-stat-meta">{{ $todayBookings->count() }} reservasi aktif hari ini</span>
            </div>
            <div class="vp-stat">
                <span class="vp-stat-label">Menunggu Pembayaran</span>
                <span class="vp-stat-value">{{ $pendingCount }}</span>
                <span class="vp-stat-meta">Perlu konfirmasi kasir / transfer</span>
            </div>
            <div class="vp-stat">
                <span class="vp-stat-label">Open Match Aktif</span>
                <span class="vp-stat-value">{{ $openMatchCount }}</span>
                <span class="vp-stat-meta">Sesi cari partner tersedia</span>
            </div>
        </div>

        <div class="vp-grid-2" style="margin-bottom:24px;">
            <div class="vp-card">
                <h2 style="margin:0 0 14px; font-size:1.1rem; color:var(--vp-navy);">Performa &amp; Okupansi per Lapangan</h2>
                @foreach ($courtStats as $row)
                    <div style="margin-bottom:14px;">
                        <div style="display:flex; justify-content:space-between; font-size:0.85rem;">
                            <strong style="color:var(--vp-navy);">{{ $row['court']->name }}</strong>
                            <span style="color:var(--vp-text-muted); font-weight:600;">{{ $row['hours'] }} jam · Rp {{ number_format($row['revenue'], 0, ',', '.') }}</span>
                        </div>
                        <div class="vp-bar-track">
                            <div class="vp-bar-fill" style="width: {{ max(4, round(($row['revenue'] / $maxRevenue) * 100)) }}%;"></div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="vp-card">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
                    <h2 style="margin:0; font-size:1.1rem; color:var(--vp-navy);">Jadwal Main Hari Ini</h2>
                    <a href="{{ route('schedule.index') }}" style="font-size:0.82rem; font-weight:700; color:var(--vp-orange);">Matriks Penuh &rarr;</a>
                </div>
                @forelse ($todayBookings as $bk)
                    <div style="display:flex; justify-content:space-between; align-items:center; padding:11px 0; border-bottom:1px solid var(--vp-border); gap:12px;">
                        <div>
                            <div style="font-weight:700; font-size:0.9rem; color:var(--vp-navy);">{{ $bk->time_range }} · {{ $bk->court->code }}</div>
                            <div style="font-size:0.8rem; color:var(--vp-text-muted);">{{ $bk->player_name }} @if($bk->is_open_match) · <span style="color:var(--vp-orange); font-weight:700;">Open Match</span> @endif</div>
                        </div>
                        <div style="display:flex; align-items:center; gap:8px;">
                            <span class="vp-badge vp-badge-{{ $bk->status_tone }}">{{ $bk->status_label }}</span>
                            @if ($bk->status === 'confirmed' || $bk->status === 'pending')
                                <form method="POST" action="{{ route('bookings.checkin', $bk->id) }}" style="margin:0;">
                                    @csrf
                                    <button type="submit" class="vp-btn vp-btn-navy vp-btn-sm">Check-in</button>
                                </form>
                            @endif
                        </div>
                    </div>
                @empty
                    <p style="color:var(--vp-text-muted); font-size:0.88rem;">Belum ada reservasi untuk hari ini.</p>
                @endforelse
            </div>
        </div>

        <div class="vp-card" style="padding:0; overflow:hidden;">
            <div style="padding:18px 22px; display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid var(--vp-border);">
                <h2 style="margin:0; font-size:1.1rem; color:var(--vp-navy);">Reservasi Terbaru</h2>
                <a href="{{ route('bookings.index') }}" class="vp-btn vp-btn-outline vp-btn-sm">Lihat Semua</a>
            </div>
            <div class="vp-table-wrap" style="border:none; border-radius:0;">
                <table class="vp-table">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Pemain</th>
                            <th>Lapangan</th>
                            <th>Jadwal</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recentBookings as $b)
                            <tr>
                                <td class="vp-mono" style="font-weight:700; color:var(--vp-navy);">{{ $b->booking_code }}</td>
                                <td>{{ $b->player_name }}</td>
                                <td>{{ $b->court->name }}</td>
                                <td>{{ $b->booking_date->translatedFormat('d M') }} · {{ $b->time_range }}</td>
                                <td style="font-weight:700;">Rp {{ number_format($b->total_price, 0, ',', '.') }}</td>
                                <td><span class="vp-badge vp-badge-{{ $b->status_tone }}">{{ $b->status_label }}</span></td>
                                <td><a href="{{ route('bookings.show', $b->id) }}" class="vp-btn vp-btn-outline vp-btn-sm">Pass</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @else
        {{-- Player Dashboard --}}
        <div class="vp-grid-3" style="margin-bottom:24px;">
            <div class="vp-stat">
                <span class="vp-stat-label">Poin Loyalitas</span>
                <span class="vp-stat-value is-orange">{{ number_format(Auth::user()->loyalty_points, 0, ',', '.') }}</span>
                <span class="vp-stat-meta">+50 pts/jam booking · +30 pts Open Match</span>
            </div>
            <div class="vp-stat">
                <span class="vp-stat-label">Jadwal Mendatang</span>
                <span class="vp-stat-value">{{ $upcomingBookings->count() }}</span>
                <span class="vp-stat-meta">Reservasi &amp; Open Match aktif</span>
            </div>
            <div class="vp-stat">
                <span class="vp-stat-label">Total Riwayat Main</span>
                <span class="vp-stat-value">{{ $myBookings->count() }}</span>
                <span class="vp-stat-meta">{{ $activeCourtsCount }} lapangan siap dipilih</span>
            </div>
        </div>

        <div class="vp-grid-2">
            <div class="vp-card">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
                    <h2 style="margin:0; font-size:1.1rem; color:var(--vp-navy);">Reservasi Saya</h2>
                    <a href="{{ route('bookings.index') }}" style="font-size:0.82rem; font-weight:700; color:var(--vp-orange);">Semua &rarr;</a>
                </div>
                @forelse ($myBookings->take(5) as $b)
                    <div style="display:flex; justify-content:space-between; align-items:center; padding:12px 0; border-bottom:1px solid var(--vp-border); gap:10px;">
                        <div>
                            <div style="font-weight:700; color:var(--vp-navy); font-size:0.9rem;">{{ $b->court->name }}</div>
                            <div style="font-size:0.8rem; color:var(--vp-text-muted);">{{ $b->booking_date->translatedFormat('d M Y') }} · {{ $b->time_range }}</div>
                        </div>
                        <div style="display:flex; align-items:center; gap:8px;">
                            <span class="vp-badge vp-badge-{{ $b->status_tone }}">{{ $b->status_label }}</span>
                            <a href="{{ route('bookings.show', $b->id) }}" class="vp-btn vp-btn-outline vp-btn-sm">Pass</a>
                        </div>
                    </div>
                @empty
                    <p style="color:var(--vp-text-muted); font-size:0.9rem;">Anda belum memiliki reservasi. Yuk booking lapangan pertama Anda!</p>
                @endforelse
            </div>

            <div class="vp-card">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
                    <h2 style="margin:0; font-size:1.1rem; color:var(--vp-navy);">Rekomendasi Open Match</h2>
                    <a href="{{ route('matches.index') }}" style="font-size:0.82rem; font-weight:700; color:var(--vp-orange);">Lihat Semua &rarr;</a>
                </div>
                @forelse ($recommendedMatches as $m)
                    <div style="display:flex; justify-content:space-between; align-items:center; padding:12px 0; border-bottom:1px solid var(--vp-border); gap:10px;">
                        <div>
                            <div style="font-weight:700; color:var(--vp-navy); font-size:0.9rem;">{{ $m->court->name }} · <span style="color:var(--vp-orange);">{{ $m->match_level }}</span></div>
                            <div style="font-size:0.8rem; color:var(--vp-text-muted);">{{ $m->booking_date->translatedFormat('d M') }} · {{ $m->time_range }} · {{ $m->matchPlayers->count() }}/{{ $m->max_players }} pemain</div>
                        </div>
                        <a href="{{ route('matches.index') }}" class="vp-btn vp-btn-orange vp-btn-sm">Cek Slot</a>
                    </div>
                @empty
                    <p style="color:var(--vp-text-muted); font-size:0.9rem;">Belum ada Open Match aktif.</p>
                @endforelse
            </div>
        </div>
    @endif
</main>
@endsection

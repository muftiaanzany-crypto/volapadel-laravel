@extends('layouts.app')
@section('title', 'Jadwal Live Lapangan')

@section('content')
<main class="vp-container vp-main">
    <div class="vp-page-head">
        <div>
            <h1 class="vp-page-title">Jadwal Live Lapangan</h1>
            <p class="vp-page-sub">
                {{ $carbonDate->translatedFormat('l, d F Y') }}
                @if ($isWeekend)
                    · <strong style="color:var(--vp-orange);">Akhir Pekan (Tarif Peak Berlaku)</strong>
                @else
                    · Tarif Peak berlaku pukul 16:00 – 22:00 WIB
                @endif
            </p>
        </div>
        <form method="GET" action="{{ route('schedule.index') }}" style="display:flex; gap:8px; align-items:center;">
            <input type="date" name="date" value="{{ $selectedDate }}" class="vp-input" style="width:auto;" onchange="this.form.submit()">
            <a href="{{ route('bookings.create', ['date' => $selectedDate]) }}" class="vp-btn vp-btn-orange">+ Book Slot</a>
        </form>
    </div>

    <div class="vp-date-strip">
        @foreach ($quickDates as $qd)
            <a href="{{ route('schedule.index', ['date' => $qd['date']]) }}"
               class="vp-date-pill {{ $qd['date'] === $selectedDate ? 'is-active' : '' }} {{ $qd['isWeekend'] ? 'is-weekend' : '' }}">
                <span>{{ $qd['day'] }}</span>
                <strong>{{ $qd['num'] }}</strong>
                <small>{{ $qd['month'] }}</small>
            </a>
        @endforeach
    </div>

    <div style="display:flex; gap:14px; flex-wrap:wrap; margin-bottom:14px; font-size:0.8rem; color:var(--vp-text-muted); font-weight:600;">
        <span><span class="vp-badge vp-badge-emerald">Kosong</span> Off-Peak</span>
        <span><span class="vp-badge vp-badge-orange">Peak</span> Jam Ramai / Weekend</span>
        <span><span class="vp-badge vp-badge-navy">Terisi</span> Private Booking</span>
        <span><span class="vp-badge vp-badge-amber">Open Match</span> Bisa Gabung</span>
    </div>

    <div class="vp-matrix-wrap">
        <table class="vp-matrix">
            <thead>
                <tr>
                    <th class="vp-hour-col">Jam WIB</th>
                    @foreach ($courts as $court)
                        <th>
                            <div>{{ $court->code }}</div>
                            <div style="font-size:0.73rem; font-weight:500; opacity:0.82;">{{ Str::after($court->name, '· ') }}</div>
                        </th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach ($hours as $hour)
                    @php $isPeak = $isWeekend || $hour >= \App\Models\Court::PEAK_START_HOUR; @endphp
                    <tr>
                        <td class="vp-hour-col vp-mono">{{ sprintf('%02d:00', $hour) }}</td>
                        @foreach ($courts as $court)
                            @php $booking = $slotMap[$court->id][$hour] ?? null; @endphp
                            <td>
                                @if ($booking)
                                    @if ($booking->is_open_match)
                                        <a href="{{ route('matches.index') }}" class="vp-cell-booked vp-cell-open">
                                            Open {{ $booking->matchPlayers->count() }}/{{ $booking->max_players }}
                                        </a>
                                    @else
                                        <span class="vp-cell-booked">
                                            {{ Auth::check() && Auth::user()->isAdmin() ? Str::before($booking->player_name, ' ') : 'Terisi' }}
                                        </span>
                                    @endif
                                @else
                                    @php $rate = $isPeak ? $court->base_price + $court->peak_surcharge : $court->base_price; @endphp
                                    <a href="{{ route('bookings.create', ['court_id' => $court->id, 'date' => $selectedDate, 'start_hour' => $hour]) }}"
                                       class="vp-cell-free {{ $isPeak ? 'vp-cell-peak' : '' }}">
                                        Rp {{ number_format($rate / 1000, 0) }}k
                                    </a>
                                @endif
                            </td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</main>
@endsection

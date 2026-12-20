@extends('layouts.app')
@section('title', 'Daftar Lapangan Padel')

@section('content')
<main class="vp-container vp-main">
    <div class="vp-page-head">
        <div>
            <h1 class="vp-page-title">Lapangan Padel VolaPadel</h1>
            <p class="vp-page-sub">5 pilihan arena berstandar internasional dengan tarif transparan Off-Peak &amp; Peak.</p>
        </div>
        @if (Auth::check() && Auth::user()->isAdmin())
            <a href="{{ route('courts.create') }}" class="vp-btn vp-btn-orange">+ Tambah Lapangan</a>
        @endif
    </div>

    <div class="vp-filter-bar">
        <a href="{{ route('courts.index') }}" class="vp-filter-pill {{ $type === '' ? 'is-active' : '' }}">Semua Tipe</a>
        @foreach (['Indoor Panoramic', 'Indoor Classic', 'Outdoor Roofed', 'Championship'] as $t)
            <a href="{{ route('courts.index', ['type' => $t]) }}" class="vp-filter-pill {{ $type === $t ? 'is-active' : '' }}">{{ $t }}</a>
        @endforeach
    </div>

    <div class="vp-grid-3">
        @foreach ($courts as $court)
            @php
                $av = $availability[$court->id] ?? ['free' => 0, 'total' => 16];
                $photoFile = match (true) {
                    str_contains($court->court_type, 'Championship') => 'court-championship.jpg',
                    str_contains($court->court_type, 'Outdoor') => 'court-outdoor.jpg',
                    str_contains($court->court_type, 'Classic') => 'court-classic.jpg',
                    default => 'court-indoor.jpg',
                };
            @endphp
            <div class="vp-card vp-card-hover">
                <div class="vp-court-visual">
                    <img src="{{ asset('images/' . $photoFile) }}" alt="{{ $court->name }}" class="vp-court-photo">
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <span class="vp-badge vp-badge-orange vp-mono">{{ $court->code }}</span>
                        <span class="vp-badge {{ $court->status === 'active' ? 'vp-badge-emerald' : 'vp-badge-rose' }}">
                            {{ $court->status === 'active' ? $av['free'] . ' slot hari ini' : 'Maintenance' }}
                        </span>
                    </div>
                    <div>
                        <div style="font-size:0.74rem; opacity:0.88;">{{ $court->court_type }}</div>
                        <div style="font-weight:800; font-size:1.05rem;">{{ $court->surface }}</div>
                    </div>
                </div>

                <h2 style="margin:0 0 6px; font-size:1.08rem; color:var(--vp-navy);">{{ $court->name }}</h2>
                <p style="margin:0; font-size:0.84rem; color:var(--vp-text-muted);">{{ $court->description }}</p>

                <div class="vp-court-tags">
                    @foreach ($court->facilities_list as $fac)
                        <span class="vp-chip">{{ $fac }}</span>
                    @endforeach
                </div>

                <div style="display:flex; justify-content:space-between; align-items:center; padding-top:12px; border-top:1px solid var(--vp-border); gap:8px;">
                    <div>
                        <div style="font-weight:800; color:var(--vp-navy);">Rp {{ number_format($court->base_price, 0, ',', '.') }}<small style="font-weight:500; color:var(--vp-text-light);">/jam</small></div>
                        <div style="font-size:0.72rem; color:var(--vp-orange); font-weight:700;">Peak +Rp {{ number_format($court->peak_surcharge, 0, ',', '.') }}</div>
                    </div>
                    <div style="display:flex; gap:6px;">
                        @if (Auth::check() && Auth::user()->isAdmin())
                            <a href="{{ route('courts.edit', $court->id) }}" class="vp-btn vp-btn-outline vp-btn-sm">Edit</a>
                        @endif
                        @if ($court->status === 'active')
                            <a href="{{ route('bookings.create', ['court_id' => $court->id, 'date' => $today]) }}" class="vp-btn vp-btn-navy vp-btn-sm">Book</a>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</main>
@endsection

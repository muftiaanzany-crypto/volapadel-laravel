@extends('layouts.app')
@section('title', 'Reservasi & Booking Lapangan Padel')

@section('content')
<section class="vp-hero">
    <div class="vp-container vp-hero-grid">
        <div>
            <div class="vp-eyebrow">
                <span style="width:8px; height:8px; border-radius:50%; background:#FF6B2C; display:inline-block;"></span>
                Booking Instan · 06:00 – 22:00 WIB
            </div>
            <h1>Main Padel Lebih Cepat.<br>Booking <span>Tanpa Ribet.</span></h1>
            <p class="vp-hero-sub">
                Cek slot lapangan secara real-time, sewa raket &amp; tabung bola, tambah sesi pelatih bersertifikat, atau gabung Open Match sesuai level permainan Anda.
            </p>
            <div class="vp-hero-cta">
                <a href="{{ route('bookings.create') }}" class="vp-btn vp-btn-orange vp-btn-lg">Booking Lapangan Sekarang</a>
                <a href="{{ route('schedule.index') }}" class="vp-btn vp-btn-white vp-btn-lg">Lihat Jadwal Live</a>
            </div>
            <div class="vp-hero-stats">
                <div class="vp-hero-stat">
                    <strong>{{ $courts->count() }}</strong>
                    <span>Lapangan Standar WPT</span>
                </div>
                <div class="vp-hero-stat">
                    <strong>{{ $totalFreeToday }}</strong>
                    <span>Slot Kosong Hari Ini</span>
                </div>
                <div class="vp-hero-stat">
                    <strong>{{ $openMatches->count() }}</strong>
                    <span>Open Match Aktif</span>
                </div>
            </div>
        </div>

        <div class="vp-hero-card">
            <div class="vp-hero-card-top">
                <div>
                    <div style="font-size:0.73rem; text-transform:uppercase; letter-spacing:0.08em; color:#FFAD87; font-weight:700;">Live Hari Ini</div>
                    <div style="font-weight:800; font-size:1.15rem; margin-top:2px;">{{ \Carbon\Carbon::parse($today)->translatedFormat('d M Y') }}</div>
                </div>
                <div class="vp-hero-ball">
                    <img src="{{ asset('images/padel-logo.svg') }}" alt="Bola Padel" style="width:46px; height:46px;">
                </div>
            </div>

            @foreach ($courts->take(4) as $court)
                @php $av = $courtAvailability[$court->id] ?? ['free' => 0, 'total' => 16]; @endphp
                <a href="{{ route('bookings.create', ['court_id' => $court->id, 'date' => $today]) }}" class="vp-quick-slot">
                    <div>
                        <strong>{{ $court->name }}</strong>
                        <small>{{ $court->court_type }} · mulai Rp {{ number_format($court->base_price / 1000, 0) }}k/jam</small>
                    </div>
                    <span class="vp-pill-free">{{ $av['free'] }} slot</span>
                </a>
            @endforeach
        </div>
    </div>
</section>

<main class="vp-container">
    {{-- Kode Promo Strip --}}
    @if ($promos->isNotEmpty())
        <section class="vp-section" style="padding-bottom: 10px;">
            <div class="vp-grid-3">
                @foreach ($promos as $promo)
                    <div class="vp-card" style="display:flex; align-items:center; justify-content:space-between; gap:12px; padding:16px 20px; border-left: 4px solid #FF6B2C;">
                        <div>
                            <div style="font-size:0.72rem; text-transform:uppercase; font-weight:700; color:var(--vp-text-light);">Kode Promo</div>
                            <div style="font-weight:700; font-size:0.9rem; color:var(--vp-navy);">{{ $promo->label }}</div>
                        </div>
                        <span class="vp-badge vp-badge-navy vp-mono">{{ $promo->code }}</span>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Pilihan Lapangan --}}
    <section class="vp-section">
        <div class="vp-section-head">
            <div>
                <h2>Lapangan Unggulan</h2>
                <p class="vp-page-sub">Karpet Mondo WPT resmi dengan pencahayaan anti-glare &amp; kaca panoramic 12mm.</p>
            </div>
            <a href="{{ route('courts.index') }}" class="vp-btn vp-btn-outline vp-btn-sm">Semua Lapangan &rarr;</a>
        </div>

        <div class="vp-grid-3">
            @foreach ($courts->take(3) as $court)
                @php
                    $av = $courtAvailability[$court->id] ?? ['free' => 0, 'total' => 16];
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
                        <span class="vp-badge vp-badge-orange vp-mono" style="align-self:flex-start;">{{ $court->code }}</span>
                        <div>
                            <div style="font-size:0.73rem; opacity:0.88;">{{ $court->court_type }}</div>
                            <div style="font-weight:800; font-size:1.05rem;">{{ $court->surface }}</div>
                        </div>
                    </div>
                    <h3 style="margin:0 0 6px; font-size:1.06rem; color:var(--vp-navy);">{{ $court->name }}</h3>
                    <p style="margin:0; font-size:0.84rem; color:var(--vp-text-muted);">{{ Str::limit($court->description, 95) }}</p>
                    <div class="vp-court-tags">
                        @foreach (array_slice($court->facilities_list, 0, 3) as $fac)
                            <span class="vp-chip">{{ $fac }}</span>
                        @endforeach
                    </div>
                    <div style="display:flex; align-items:center; justify-content:space-between; padding-top:12px; border-top:1px solid var(--vp-border);">
                        <div>
                            <strong style="color:var(--vp-navy); font-size:1.05rem;">Rp {{ number_format($court->base_price, 0, ',', '.') }}</strong>
                            <small style="color:var(--vp-text-light);">/jam · {{ $av['free'] }} kosong</small>
                        </div>
                        <a href="{{ route('bookings.create', ['court_id' => $court->id, 'date' => $today]) }}" class="vp-btn vp-btn-navy vp-btn-sm">Pilih</a>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Open Match Highlight --}}
    <section class="vp-section" style="padding-top: 8px;">
        <div class="vp-section-head">
            <div>
                <h2>Open Match · Cari Partner Main</h2>
                <p class="vp-page-sub">Belum punya 4 pemain? Gabung sesi terbuka dan patungan biaya otomatis.</p>
            </div>
            <a href="{{ route('matches.index') }}" class="vp-btn vp-btn-outline vp-btn-sm">Lihat Semua Match &rarr;</a>
        </div>

        <div class="vp-grid-3">
            @forelse ($openMatches as $match)
                @php $joined = $match->matchPlayers->count(); $max = $match->max_players; @endphp
                <div class="vp-card vp-card-hover">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
                        <span class="vp-badge vp-badge-orange">{{ $match->match_level }}</span>
                        <span class="vp-badge vp-badge-navy">{{ $match->booking_date->translatedFormat('d M') }} · {{ $match->time_range }}</span>
                    </div>
                    <h3 style="margin:0 0 4px; font-size:1rem; color:var(--vp-navy);">{{ $match->court->name }}</h3>
                    <p style="margin:0; font-size:0.83rem; color:var(--vp-text-muted);">{{ $match->notes ?: 'Match santai & kompetitif terbuka untuk komunitas.' }}</p>
                    <div class="vp-slots-dots">
                        @for ($i = 0; $i < $max; $i++)
                            <span class="vp-slot-dot {{ $i < $joined ? 'is-filled' : 'is-open' }}">
                                {{ $i < $joined ? strtoupper(substr($match->matchPlayers[$i]->player_name, 0, 1)) : '+' }}
                            </span>
                        @endfor
                        <span style="align-self:center; margin-left:6px; font-size:0.8rem; color:var(--vp-text-muted); font-weight:600;">
                            {{ $joined }}/{{ $max }} pemain
                        </span>
                    </div>
                    <div style="display:flex; justify-content:space-between; align-items:center; padding-top:12px; border-top:1px solid var(--vp-border);">
                        <div>
                            <small style="display:block; color:var(--vp-text-light); font-size:0.72rem;">Split / orang</small>
                            <strong style="color:var(--vp-orange);">Rp {{ number_format($match->split_price, 0, ',', '.') }}</strong>
                        </div>
                        <a href="{{ route('matches.index') }}" class="vp-btn vp-btn-orange vp-btn-sm">Gabung</a>
                    </div>
                </div>
            @empty
                <div class="vp-card" style="grid-column:1/-1; text-align:center; color:var(--vp-text-muted);">
                    Belum ada Open Match aktif saat ini. Buat booking baru dan aktifkan opsi Open Match!
                </div>
            @endforelse
        </div>
    </section>

    {{-- Banner Sewa Raket & Perlengkapan --}}
    <section class="vp-section" style="padding-top: 8px; padding-bottom: 16px;">
        <div class="vp-gear-banner">
            <span class="vp-badge vp-badge-orange" style="margin-bottom:12px;">Pro Shop Rental</span>
            <h2>Lupa Bawa Raket atau Butuh Bola Baru?</h2>
            <p>Sewa raket carbon Bullpadel &amp; Head, tabung bola standar FIP, serta pesan sesi pelatih langsung saat checkout booking lapangan.</p>
            <a href="{{ route('catalog.index') }}" class="vp-btn vp-btn-orange">Lihat Sewa &amp; Pelatih &rarr;</a>
        </div>
    </section>

    {{-- Pelatih Highlight --}}
    <section class="vp-section" style="padding-top: 8px;">
        <div class="vp-section-head">
            <div>
                <h2>Pelatih Tersertifikasi</h2>
                <p class="vp-page-sub">Tingkatkan bandeja, vibora, dan taktik ganda langsung bersama coach profesional.</p>
            </div>
            <a href="{{ route('catalog.index') }}" class="vp-btn vp-btn-outline vp-btn-sm">Katalog Sewa &amp; Coach &rarr;</a>
        </div>
        <div class="vp-grid-3">
            @foreach ($coaches as $coach)
                <div class="vp-card">
                    <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:10px;">
                        <span class="vp-badge vp-badge-navy">{{ $coach->certification }}</span>
                        <strong style="color:var(--vp-orange); font-size:0.85rem;">&#9733; {{ number_format($coach->rating, 1) }}</strong>
                    </div>
                    <h3 style="margin:0 0 4px; color:var(--vp-navy); font-size:1.02rem;">{{ $coach->name }}</h3>
                    <div style="font-size:0.8rem; font-weight:700; color:var(--vp-orange); margin-bottom:6px;">{{ $coach->specialty }}</div>
                    <p style="margin:0 0 12px; font-size:0.82rem; color:var(--vp-text-muted);">{{ $coach->bio }}</p>
                    <div style="font-weight:800; color:var(--vp-navy);">Rp {{ number_format($coach->hourly_fee, 0, ',', '.') }} <small style="font-weight:500; color:var(--vp-text-light);">/jam</small></div>
                </div>
            @endforeach
        </div>
    </section>
</main>
@endsection

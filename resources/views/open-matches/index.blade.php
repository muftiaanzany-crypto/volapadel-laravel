@extends('layouts.app')
@section('title', 'Open Match Komunitas')

@section('content')
<main class="vp-container vp-main">
    <div class="vp-page-head">
        <div>
            <h1 class="vp-page-title">Open Match · Cari Partner</h1>
            <p class="vp-page-sub">Gabung sesi padel terbuka sesuai level Anda. Biaya lapangan otomatis dibagi rata (split bill) untuk 4 pemain.</p>
        </div>
        <a href="{{ route('bookings.create') }}" class="vp-btn vp-btn-orange">+ Buat Open Match</a>
    </div>

    <div class="vp-filter-bar">
        <a href="{{ route('matches.index') }}" class="vp-filter-pill {{ $level === '' ? 'is-active' : '' }}">Semua Level</a>
        @foreach (['Beginner', 'Intermediate', 'Advanced', 'Pro'] as $lvl)
            <a href="{{ route('matches.index', ['level' => $lvl]) }}" class="vp-filter-pill {{ $level === $lvl ? 'is-active' : '' }}">{{ $lvl }}</a>
        @endforeach
    </div>

    <div class="vp-grid-3">
        @forelse ($matches as $match)
            @php
                $joined = $match->matchPlayers->count();
                $max = $match->max_players;
                $isJoined = Auth::check() && $match->matchPlayers->contains('user_id', Auth::id());
                $isHost = Auth::check() && $match->matchPlayers->where('user_id', Auth::id())->where('is_host', true)->isNotEmpty();
            @endphp
            <div class="vp-card vp-card-hover">
                <div style="display:flex; justify-content:space-between; align-items:center; gap:8px; margin-bottom:10px;">
                    <span class="vp-badge vp-badge-orange">{{ $match->match_level }}</span>
                    <span class="vp-badge vp-badge-navy">{{ $match->booking_date->translatedFormat('d M Y') }}</span>
                </div>
                <h2 style="margin:0 0 4px; font-size:1.08rem; color:var(--vp-navy);">{{ $match->court->name }}</h2>
                <div style="font-size:0.84rem; font-weight:700; color:var(--vp-orange); margin-bottom:8px;">{{ $match->time_range }} WIB ({{ $match->duration_hours }} jam)</div>
                <p style="margin:0; font-size:0.83rem; color:var(--vp-text-muted);">{{ $match->notes ?: 'Match terbuka untuk komunitas VolaPadel.' }}</p>

                <div class="vp-slots-dots">
                    @for ($i = 0; $i < $max; $i++)
                        @php $p = $match->matchPlayers[$i] ?? null; @endphp
                        <span class="vp-slot-dot {{ $p ? 'is-filled' : 'is-open' }}" title="{{ $p ? $p->player_name . ' (' . $p->skill_level . ')' : 'Slot kosong' }}">
                            {{ $p ? strtoupper(substr($p->player_name, 0, 1)) : '+' }}
                        </span>
                    @endfor
                    <span style="align-self:center; margin-left:6px; font-size:0.8rem; color:var(--vp-text-muted); font-weight:600;">{{ $joined }}/{{ $max }} terisi</span>
                </div>

                <div style="font-size:0.78rem; color:var(--vp-text-muted); margin-bottom:14px;">
                    Host: <strong style="color:var(--vp-navy);">{{ $match->player_name }}</strong>
                </div>

                <div style="display:flex; justify-content:space-between; align-items:center; padding-top:12px; border-top:1px solid var(--vp-border); gap:10px;">
                    <div>
                        <small style="display:block; color:var(--vp-text-light); font-size:0.72rem;">Patungan / orang</small>
                        <strong style="color:var(--vp-navy); font-size:1.02rem;">Rp {{ number_format($match->split_price, 0, ',', '.') }}</strong>
                    </div>

                    @auth
                        @if ($isHost)
                            <a href="{{ route('bookings.show', $match->id) }}" class="vp-btn vp-btn-outline vp-btn-sm">Kelola Host</a>
                        @elseif ($isJoined)
                            <form method="POST" action="{{ route('matches.leave', $match->id) }}" style="margin:0;">
                                @csrf @method('DELETE')
                                <button type="submit" class="vp-btn vp-btn-danger vp-btn-sm">Keluar</button>
                            </form>
                        @elseif ($joined >= $max)
                            <span class="vp-badge vp-badge-muted">Penuh</span>
                        @else
                            <form method="POST" action="{{ route('matches.join', $match->id) }}" style="margin:0;">
                                @csrf
                                <button type="submit" class="vp-btn vp-btn-orange vp-btn-sm">Gabung Match</button>
                            </form>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="vp-btn vp-btn-orange vp-btn-sm">Masuk &amp; Gabung</a>
                    @endauth
                </div>
            </div>
        @empty
            <div class="vp-card" style="grid-column:1/-1; text-align:center; padding:36px; color:var(--vp-text-muted);">
                Belum ada Open Match untuk level ini.
            </div>
        @endforelse
    </div>
</main>
@endsection

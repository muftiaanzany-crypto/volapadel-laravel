@extends('layouts.app')
@section('title', 'Sewa Perlengkapan & Pelatih')

@section('content')
<main class="vp-container vp-main">
    <div class="vp-page-head">
        <div>
            <h1 class="vp-page-title">Sewa Perlengkapan &amp; Pelatih</h1>
            <p class="vp-page-sub">Tambahkan raket premium, tabung bola baru, atau sesi coaching langsung saat booking lapangan.</p>
        </div>
        <a href="{{ route('bookings.create') }}" class="vp-btn vp-btn-orange">+ Booking dengan Add-on</a>
    </div>

    <div class="vp-gear-banner">
        <span class="vp-badge vp-badge-orange" style="margin-bottom:10px;">VolaPadel Pro Shop &amp; Academy</span>
        <h2>Sewa Raket Premium &amp; Sesi Pelatih</h2>
        <p>Peralatan selalu dirawat berkala, bola baru bertekanan standar FIP, dan pelatih bersertifikat siap membantu meningkatkan permainan Anda.</p>
        <a href="{{ route('bookings.create') }}" class="vp-btn vp-btn-orange">+ Booking Sekarang</a>
    </div>

    <h2 style="font-size:1.2rem; color:var(--vp-navy); margin:0 0 14px;">Perlengkapan Padel</h2>
    <div class="vp-grid-3" style="margin-bottom:32px;">
        @foreach ($equipments as $eq)
            <div class="vp-card vp-card-hover">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
                    <span class="vp-badge vp-badge-navy">{{ $eq->category }}</span>
                    <span style="font-size:0.78rem; color:var(--vp-text-light); font-weight:700;">Stok: {{ $eq->stock }}</span>
                </div>
                <h3 style="margin:0 0 6px; font-size:1.02rem; color:var(--vp-navy);">{{ $eq->name }}</h3>
                <p style="margin:0 0 14px; font-size:0.83rem; color:var(--vp-text-muted);">{{ $eq->description }}</p>
                <div style="display:flex; justify-content:space-between; align-items:center;">
                    <strong style="color:var(--vp-orange); font-size:1.05rem;">Rp {{ number_format($eq->rental_price, 0, ',', '.') }}</strong>
                    @if (Auth::check() && Auth::user()->isAdmin())
                        <form method="POST" action="{{ route('catalog.equipment.destroy', $eq->id) }}" onsubmit="return confirm('Hapus item ini?');" style="margin:0;">
                            @csrf @method('DELETE')
                            <button type="submit" class="vp-btn vp-btn-danger vp-btn-sm">Hapus</button>
                        </form>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    <h2 style="font-size:1.2rem; color:var(--vp-navy); margin:0 0 14px;">Pelatih Tersertifikasi</h2>
    <div class="vp-grid-3" style="margin-bottom:32px;">
        @foreach ($coaches as $coach)
            <div class="vp-card vp-card-hover">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
                    <span class="vp-badge vp-badge-orange">{{ $coach->certification }}</span>
                    <strong style="color:var(--vp-navy); font-size:0.88rem;">&#9733; {{ number_format($coach->rating, 1) }}</strong>
                </div>
                <h3 style="margin:0 0 4px; font-size:1.06rem; color:var(--vp-navy);">{{ $coach->name }}</h3>
                <div style="font-size:0.8rem; font-weight:700; color:var(--vp-orange); margin-bottom:8px;">{{ $coach->specialty }}</div>
                <p style="margin:0 0 14px; font-size:0.83rem; color:var(--vp-text-muted);">{{ $coach->bio }}</p>
                <div style="display:flex; justify-content:space-between; align-items:center;">
                    <strong style="color:var(--vp-navy); font-size:1.05rem;">Rp {{ number_format($coach->hourly_fee, 0, ',', '.') }}<small style="color:var(--vp-text-light); font-weight:500;">/jam</small></strong>
                    @if (Auth::check() && Auth::user()->isAdmin())
                        <form method="POST" action="{{ route('catalog.coach.destroy', $coach->id) }}" onsubmit="return confirm('Hapus pelatih ini?');" style="margin:0;">
                            @csrf @method('DELETE')
                            <button type="submit" class="vp-btn vp-btn-danger vp-btn-sm">Hapus</button>
                        </form>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    @if (Auth::check() && Auth::user()->isAdmin())
        <div class="vp-grid-2">
            <div class="vp-card">
                <h3 style="margin:0 0 14px; color:var(--vp-navy);">+ Tambah Perlengkapan</h3>
                <form method="POST" action="{{ route('catalog.equipment.store') }}">
                    @csrf
                    <div class="vp-field">
                        <label class="vp-label">Nama Item</label>
                        <input type="text" name="name" class="vp-input" required placeholder="Raket Nox AT10">
                    </div>
                    <div class="vp-form-row">
                        <div class="vp-field">
                            <label class="vp-label">Kategori</label>
                            <select name="category" class="vp-select">
                                <option value="Raket">Raket</option>
                                <option value="Bola">Bola</option>
                                <option value="Aksesori">Aksesori</option>
                            </select>
                        </div>
                        <div class="vp-field">
                            <label class="vp-label">Harga Sewa (Rp)</label>
                            <input type="number" name="rental_price" class="vp-input" required value="50000">
                        </div>
                    </div>
                    <div class="vp-field">
                        <label class="vp-label">Stok</label>
                        <input type="number" name="stock" class="vp-input" required value="10">
                    </div>
                    <div class="vp-field">
                        <label class="vp-label">Deskripsi</label>
                        <input type="text" name="description" class="vp-input">
                    </div>
                    <button type="submit" class="vp-btn vp-btn-navy">Simpan Item</button>
                </form>
            </div>

            <div class="vp-card">
                <h3 style="margin:0 0 14px; color:var(--vp-navy);">+ Tambah Pelatih</h3>
                <form method="POST" action="{{ route('catalog.coach.store') }}">
                    @csrf
                    <div class="vp-field">
                        <label class="vp-label">Nama Pelatih</label>
                        <input type="text" name="name" class="vp-input" required placeholder="Coach Arya Pratama">
                    </div>
                    <div class="vp-form-row">
                        <div class="vp-field">
                            <label class="vp-label">Sertifikasi</label>
                            <input type="text" name="certification" class="vp-input" required placeholder="FIP Level 1">
                        </div>
                        <div class="vp-field">
                            <label class="vp-label">Tarif / Jam (Rp)</label>
                            <input type="number" name="hourly_fee" class="vp-input" required value="200000">
                        </div>
                    </div>
                    <div class="vp-field">
                        <label class="vp-label">Spesialisasi</label>
                        <input type="text" name="specialty" class="vp-input" required placeholder="Volley & Defense Wall">
                    </div>
                    <div class="vp-field">
                        <label class="vp-label">Bio Singkat</label>
                        <input type="text" name="bio" class="vp-input">
                    </div>
                    <button type="submit" class="vp-btn vp-btn-orange">Simpan Pelatih</button>
                </form>
            </div>
        </div>
    @endif
</main>
@endsection

@extends('layouts.app')
@section('title', 'Booking Lapangan Baru')

@section('content')
<main class="vp-container vp-main">
    <div class="vp-page-head">
        <div>
            <h1 class="vp-page-title">Booking Lapangan Padel</h1>
            <p class="vp-page-sub">Pilih lapangan, tanggal, jam bermain, sewa perlengkapan, atau tambahkan sesi pelatih.</p>
        </div>
        <a href="{{ route('schedule.index', ['date' => $selectedDate]) }}" class="vp-btn vp-btn-outline">Lihat Matriks Jadwal</a>
    </div>

    @if ($errors->any())
        <div class="vp-alert vp-alert-error">
            <div>
                <strong>Periksa kembali isian Anda:</strong>
                <ul style="margin:6px 0 0 18px; padding:0;">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <form method="POST" action="{{ route('bookings.store') }}" id="vp-booking-form">
        @csrf
        <div class="vp-grid-booking">
            <div>
                {{-- 1. Pilih Lapangan & Jadwal --}}
                <div class="vp-card" style="margin-bottom:18px;">
                    <h2 style="margin:0 0 16px; font-size:1.08rem; color:var(--vp-navy);">1. Lapangan &amp; Waktu Bermain</h2>
                    <div class="vp-form-row">
                        <div class="vp-field">
                            <label class="vp-label" for="vp-court-id">Pilih Lapangan</label>
                            <select id="vp-court-id" name="court_id" class="vp-select" required>
                                @foreach ($courts as $court)
                                    <option value="{{ $court->id }}" {{ old('court_id', $selectedCourtId) == $court->id ? 'selected' : '' }}>
                                        {{ $court->code }} — {{ $court->name }} (Rp {{ number_format($court->base_price / 1000, 0) }}k)
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="vp-field">
                            <label class="vp-label" for="vp-booking-date">Tanggal Main</label>
                            <input type="date" id="vp-booking-date" name="booking_date" value="{{ old('booking_date', $selectedDate) }}" class="vp-input" required>
                        </div>
                    </div>

                    <div class="vp-form-row">
                        <div class="vp-field">
                            <label class="vp-label" for="vp-duration">Durasi Bermain</label>
                            <select id="vp-duration" name="duration_hours" class="vp-select" required>
                                @foreach ([1, 2, 3, 4] as $d)
                                    <option value="{{ $d }}" {{ (int) old('duration_hours', 2) === $d ? 'selected' : '' }}>{{ $d }} Jam</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="vp-field">
                            <label class="vp-label" for="vp-start-hour">Jam Mulai (dipilih dari slot di bawah)</label>
                            <input type="number" id="vp-start-hour" name="start_hour" value="{{ old('start_hour', $selectedHour) }}" min="6" max="21" class="vp-input vp-mono" required readonly>
                        </div>
                    </div>

                    <div class="vp-field" style="margin-bottom:0;">
                        <label class="vp-label">Pilih Slot Jam Tersedia</label>
                        <div id="vp-slot-grid" class="vp-slot-grid"></div>
                        <small id="vp-slot-hint" style="display:block; margin-top:8px; color:var(--vp-text-muted); font-size:0.8rem;"></small>
                    </div>
                </div>

                {{-- 2. Sewa Perlengkapan & Pelatih --}}
                <div class="vp-card" style="margin-bottom:18px;">
                    <h2 style="margin:0 0 14px; font-size:1.08rem; color:var(--vp-navy);">2. Add-on Perlengkapan &amp; Pelatih</h2>
                    <div class="vp-field">
                        <label class="vp-label" for="vp-coach-id">Tambah Pelatih (Opsional)</label>
                        <select id="vp-coach-id" name="coach_id" class="vp-select">
                            <option value="" data-fee="0">— Tanpa Pelatih —</option>
                            @foreach ($coaches as $coach)
                                <option value="{{ $coach->id }}" data-fee="{{ $coach->hourly_fee }}" {{ old('coach_id') == $coach->id ? 'selected' : '' }}>
                                    {{ $coach->name }} ({{ $coach->certification }}) — +Rp {{ number_format($coach->hourly_fee, 0, ',', '.') }}/jam
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <label class="vp-label">Sewa Raket, Bola &amp; Aksesori</label>
                    @foreach ($equipments as $eq)
                        <div class="vp-eq-row">
                            <div>
                                <div style="font-weight:700; font-size:0.9rem; color:var(--vp-navy);">{{ $eq->name }}</div>
                                <div style="font-size:0.78rem; color:var(--vp-text-muted);">{{ $eq->category }} · Rp {{ number_format($eq->rental_price, 0, ',', '.') }}/unit · Stok {{ $eq->stock }}</div>
                            </div>
                            <input type="number" name="equipments[{{ $eq->id }}]" value="{{ old('equipments.' . $eq->id, 0) }}"
                                   min="0" max="10" data-price="{{ $eq->rental_price }}" class="vp-qty-input">
                        </div>
                    @endforeach
                </div>

                {{-- 3. Data Pemesan & Open Match --}}
                <div class="vp-card">
                    <h2 style="margin:0 0 16px; font-size:1.08rem; color:var(--vp-navy);">3. Data Pemesan &amp; Opsi Match</h2>
                    <div class="vp-form-row">
                        <div class="vp-field">
                            <label class="vp-label" for="player_name">Nama Pemesan</label>
                            <input id="player_name" type="text" name="player_name" value="{{ old('player_name', Auth::user()->name) }}" class="vp-input" required>
                        </div>
                        <div class="vp-field">
                            <label class="vp-label" for="player_phone">No. WhatsApp</label>
                            <input id="player_phone" type="text" name="player_phone" value="{{ old('player_phone', Auth::user()->phone ?? '0812-0000-0000') }}" class="vp-input" required>
                        </div>
                    </div>
                    <div class="vp-form-row">
                        <div class="vp-field">
                            <label class="vp-label" for="player_email">Email</label>
                            <input id="player_email" type="email" name="player_email" value="{{ old('player_email', Auth::user()->email) }}" class="vp-input" required>
                        </div>
                        <div class="vp-field">
                            <label class="vp-label" for="payment_method">Metode Pembayaran</label>
                            <select id="payment_method" name="payment_method" class="vp-select" required>
                                @foreach (['QRIS', 'Transfer Bank', 'Bayar di Lokasi'] as $pm)
                                    <option value="{{ $pm }}" {{ old('payment_method', 'QRIS') === $pm ? 'selected' : '' }}>{{ $pm }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div style="background:var(--vp-navy-soft); border:1px solid var(--vp-border); border-radius:12px; padding:14px 16px; margin-bottom:16px;">
                        <label style="display:flex; align-items:center; gap:10px; font-weight:700; color:var(--vp-navy); cursor:pointer;">
                            <input type="checkbox" id="vp-open-match-toggle" name="is_open_match" value="1" {{ old('is_open_match') ? 'checked' : '' }}>
                            Jadikan Open Match (cari partner bermain sampai 4 orang)
                        </label>
                        <div id="vp-open-match-options" style="display:none; margin-top:12px;">
                            <label class="vp-label" for="match_level">Level Open Match</label>
                            <select id="match_level" name="match_level" class="vp-select">
                                @foreach (['Beginner', 'Intermediate', 'Advanced', 'Pro'] as $lvl)
                                    <option value="{{ $lvl }}" {{ old('match_level', Auth::user()->skill_level) === $lvl ? 'selected' : '' }}>{{ $lvl }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="vp-field" style="margin-bottom:0;">
                        <label class="vp-label" for="notes">Catatan (Opsional)</label>
                        <textarea id="notes" name="notes" rows="2" class="vp-textarea" placeholder="Contoh: minta bola baru atau format Americano">{{ old('notes') }}</textarea>
                    </div>
                </div>
            </div>

            {{-- Summary Panel Sticky --}}
            <div class="vp-summary-sticky">
                <div class="vp-card vp-card-navy">
                    <div style="display:flex; align-items:center; gap:10px; margin-bottom:16px;">
                        <img src="{{ asset('images/padel-logo.svg') }}" alt="VolaPadel" style="width:32px; height:32px;">
                        <div>
                            <div style="font-size:0.7rem; text-transform:uppercase; letter-spacing:0.08em; color:#FFAD87; font-weight:700;">Ringkasan Biaya</div>
                            <div style="font-weight:800; font-size:1.05rem;">Instant Court Checkout</div>
                        </div>
                    </div>

                    <div class="vp-sum-row">
                        <span style="opacity:0.75;">Waktu Main</span>
                        <strong id="sum-time" class="vp-mono">—</strong>
                    </div>
                    <div class="vp-sum-row">
                        <span style="opacity:0.75;">Lapangan (<small id="sum-court-rate">Off-Peak</small>)</span>
                        <strong id="sum-court">Rp 0</strong>
                    </div>
                    <div class="vp-sum-row">
                        <span style="opacity:0.75;">Sewa Perlengkapan</span>
                        <strong id="sum-equip">Rp 0</strong>
                    </div>
                    <div class="vp-sum-row">
                        <span style="opacity:0.75;">Pelatih</span>
                        <strong id="sum-coach">Rp 0</strong>
                    </div>
                    <div class="vp-sum-row" id="sum-discount-row" style="display:none; color:#6EE7B7;">
                        <span>Diskon Promo</span>
                        <strong id="sum-discount">-Rp 0</strong>
                    </div>

                    <div class="vp-sum-total">
                        <span style="font-weight:700;">Total Bayar</span>
                        <strong id="sum-total">Rp 0</strong>
                    </div>
                    <div style="text-align:right; font-size:0.78rem; color:rgba(255,255,255,0.68); margin-bottom:18px;">
                        Split Bill: <strong id="sum-split" style="color:#FFAD87;">Rp 0 / org</strong>
                    </div>

                    {{-- Kode Promo --}}
                    <div style="margin-bottom:16px;">
                        <label style="display:block; font-size:0.76rem; font-weight:700; margin-bottom:6px; color:rgba(255,255,255,0.85);">Kode Promo</label>
                        <div style="display:flex; gap:8px;">
                            <input type="text" id="vp-promo-code" name="promo_code" value="{{ old('promo_code') }}" class="vp-input vp-mono" placeholder="PADELNEW" style="text-transform:uppercase;">
                            <button type="button" id="vp-apply-promo" class="vp-btn vp-btn-outline vp-btn-sm" style="background:rgba(255,255,255,0.1); color:#fff; border-color:rgba(255,255,255,0.25);">Pakai</button>
                        </div>
                        <small id="vp-promo-msg" style="display:block; margin-top:6px; font-size:0.76rem;"></small>
                        <div style="display:flex; gap:6px; flex-wrap:wrap; margin-top:8px;">
                            @foreach ($promos as $promo)
                                <button type="button" data-promo-code="{{ $promo->code }}"
                                        style="border:1px solid rgba(255,255,255,0.22); background:rgba(255,255,255,0.08); color:#FFAD87; border-radius:6px; padding:3px 8px; font-size:0.7rem; font-weight:700; cursor:pointer;">
                                    {{ $promo->code }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <button type="submit" class="vp-btn vp-btn-orange vp-btn-block vp-btn-lg">Konfirmasi Reservasi</button>
                    <p style="margin:10px 0 0; font-size:0.74rem; text-align:center; opacity:0.65;">
                        QRIS otomatis terkonfirmasi · E-Pass langsung siap dicetak.
                    </p>
                </div>
            </div>
        </div>
    </form>
</main>
@endsection

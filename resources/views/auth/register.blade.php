@extends('layouts.app')
@section('title', 'Daftar Member Baru')

@section('content')
<div class="vp-auth-wrap">
    <div class="vp-auth-card">
        <div class="vp-auth-side">
            <div>
                <div style="display:flex; align-items:center; gap:12px; margin-bottom:32px;">
                    <img src="{{ asset('images/padel-logo.svg') }}" alt="VolaPadel" style="width:46px; height:46px;">
                    <div>
                        <div style="font-weight:800; font-size:1.3rem;">Vola<span style="color:#FF6B2C;">Padel</span></div>
                        <div style="font-size:0.7rem; opacity:0.65; letter-spacing:0.08em; text-transform:uppercase;">Member Registration</div>
                    </div>
                </div>
                <h2 style="font-size:1.7rem; font-weight:800; line-height:1.2; margin:0 0 14px;">Bonus 100 Poin Loyalitas untuk Member Baru.</h2>
                <p style="opacity:0.76; font-size:0.9rem; margin:0;">
                    Pilih level permainan Anda agar mudah dicocokkan saat bergabung ke sesi Open Match di VolaPadel.
                </p>
            </div>
            <div style="position:relative; z-index:2; margin-top:28px; font-size:0.8rem; opacity:0.78;">
                Gunakan kode <strong style="color:#FFAD87;">PADELNEW</strong> untuk diskon 15% booking perdana.
            </div>
        </div>

        <div class="vp-auth-form">
            <h1 style="margin:0 0 6px; font-size:1.45rem; color:var(--vp-navy); font-weight:800;">Buat Akun Member</h1>
            <p style="margin:0 0 22px; color:var(--vp-text-muted); font-size:0.88rem;">Daftar dalam 30 detik dan langsung booking lapangan.</p>

            <form method="POST" action="{{ route('register.store') }}">
                @csrf
                <div class="vp-field">
                    <label class="vp-label" for="name">Nama Lengkap</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" class="vp-input" placeholder="Contoh: Dimas Aditya" required>
                    @error('name') <span class="vp-error">{{ $message }}</span> @enderror
                </div>

                <div class="vp-form-row">
                    <div class="vp-field">
                        <label class="vp-label" for="email">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" class="vp-input" placeholder="dimas@email.com" required>
                        @error('email') <span class="vp-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="vp-field">
                        <label class="vp-label" for="phone">No. WhatsApp</label>
                        <input id="phone" type="text" name="phone" value="{{ old('phone') }}" class="vp-input" placeholder="0812-xxxx-xxxx" required>
                        @error('phone') <span class="vp-error">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="vp-field">
                    <label class="vp-label" for="skill_level">Level Permainan</label>
                    <select id="skill_level" name="skill_level" class="vp-select" required>
                        @foreach (['Beginner', 'Intermediate', 'Advanced', 'Pro'] as $lvl)
                            <option value="{{ $lvl }}" {{ old('skill_level', 'Intermediate') === $lvl ? 'selected' : '' }}>{{ $lvl }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="vp-form-row">
                    <div class="vp-field">
                        <label class="vp-label" for="password">Password</label>
                        <input id="password" type="password" name="password" class="vp-input" placeholder="Min. 6 karakter" required>
                        @error('password') <span class="vp-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="vp-field">
                        <label class="vp-label" for="password_confirmation">Konfirmasi Password</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" class="vp-input" placeholder="Ulangi password" required>
                    </div>
                </div>

                <button type="submit" class="vp-btn vp-btn-orange vp-btn-block vp-btn-lg">Daftar &amp; Mulai Main</button>
            </form>

            <p style="margin:20px 0 0; text-align:center; font-size:0.86rem; color:var(--vp-text-muted);">
                Sudah punya akun? <a href="{{ route('login') }}" style="color:var(--vp-orange); font-weight:700;">Masuk di sini</a>
            </p>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')
@section('title', 'Masuk Akun')

@section('content')
<div class="vp-auth-wrap">
    <div class="vp-auth-card">
        <div class="vp-auth-side">
            <div>
                <div style="display:flex; align-items:center; gap:12px; margin-bottom:32px;">
                    <img src="{{ asset('images/padel-logo.svg') }}" alt="VolaPadel" style="width:46px; height:46px;">
                    <div>
                        <div style="font-weight:800; font-size:1.3rem;">Vola<span style="color:#FF6B2C;">Padel</span></div>
                        <div style="font-size:0.7rem; opacity:0.65; letter-spacing:0.08em; text-transform:uppercase;">Court Reservation Club</div>
                    </div>
                </div>
                <h2 style="font-size:1.75rem; font-weight:800; line-height:1.18; margin:0 0 14px;">Siap turun ke lapangan hari ini?</h2>
                <p style="opacity:0.76; font-size:0.9rem; margin:0;">
                    Kelola jadwal booking, kumpulkan poin loyalitas, cetak Court Pass, dan gabung Open Match bersama komunitas VolaPadel.
                </p>
            </div>

            <div style="position:relative; z-index:2; margin-top:32px; background:rgba(255,255,255,0.08); border:1px solid rgba(255,255,255,0.12); border-radius:12px; padding:14px 16px; font-size:0.8rem;">
                <div style="color:#FFAD87; font-weight:700; margin-bottom:6px; text-transform:uppercase; letter-spacing:0.05em; font-size:0.7rem;">Akun Demo Siap Pakai</div>
                <div style="margin-bottom:4px;"><strong>Admin:</strong> <span class="vp-mono">admin@volapadel.id</span> / <span class="vp-mono">admin123</span></div>
                <div><strong>Member:</strong> <span class="vp-mono">rizky@volapadel.id</span> / <span class="vp-mono">player123</span></div>
            </div>
        </div>

        <div class="vp-auth-form">
            <h1 style="margin:0 0 6px; font-size:1.5rem; color:var(--vp-navy); font-weight:800;">Masuk ke VolaPadel</h1>
            <p style="margin:0 0 24px; color:var(--vp-text-muted); font-size:0.88rem;">Masukkan email dan password akun Anda.</p>

            <form method="POST" action="{{ route('login.store') }}">
                @csrf
                <div class="vp-field">
                    <label class="vp-label" for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" class="vp-input" placeholder="nama@volapadel.id" required autofocus>
                    @error('email') <span class="vp-error">{{ $message }}</span> @enderror
                </div>

                <div class="vp-field">
                    <label class="vp-label" for="password">Password</label>
                    <input id="password" type="password" name="password" class="vp-input" placeholder="••••••••" required>
                    @error('password') <span class="vp-error">{{ $message }}</span> @enderror
                </div>

                <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:20px; font-size:0.84rem;">
                    <label style="display:inline-flex; align-items:center; gap:7px; color:var(--vp-text-muted); cursor:pointer;">
                        <input type="checkbox" name="remember"> Ingat saya
                    </label>
                </div>

                <button type="submit" class="vp-btn vp-btn-orange vp-btn-block vp-btn-lg">Masuk</button>
            </form>

            <p style="margin:22px 0 0; text-align:center; font-size:0.86rem; color:var(--vp-text-muted);">
                Belum punya akun? <a href="{{ route('register') }}" style="color:var(--vp-orange); font-weight:700;">Daftar sekarang</a>
            </p>
        </div>
    </div>
</div>
@endsection

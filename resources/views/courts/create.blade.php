@extends('layouts.app')
@section('title', 'Tambah Lapangan')

@section('content')
<main class="vp-container vp-main" style="max-width:720px;">
    <div class="vp-page-head">
        <div>
            <h1 class="vp-page-title">Tambah Lapangan Baru</h1>
            <p class="vp-page-sub">Tambahkan arena padel baru ke sistem reservasi VolaPadel.</p>
        </div>
        <a href="{{ route('courts.index') }}" class="vp-btn vp-btn-outline">&larr; Kembali</a>
    </div>

    <div class="vp-card">
        <form method="POST" action="{{ route('courts.store') }}">
            @csrf
            <div class="vp-form-row">
                <div class="vp-field">
                    <label class="vp-label">Kode Lapangan</label>
                    <input type="text" name="code" value="{{ old('code') }}" class="vp-input vp-mono" placeholder="VP-06" required>
                    @error('code') <span class="vp-error">{{ $message }}</span> @enderror
                </div>
                <div class="vp-field">
                    <label class="vp-label">Nama Lapangan</label>
                    <input type="text" name="name" value="{{ old('name') }}" class="vp-input" placeholder="Court 6 · Sky Arena" required>
                </div>
            </div>
            <div class="vp-form-row">
                <div class="vp-field">
                    <label class="vp-label">Tipe Arena</label>
                    <select name="court_type" class="vp-select" required>
                        @foreach (['Indoor Panoramic', 'Indoor Classic', 'Outdoor Roofed', 'Championship'] as $t)
                            <option value="{{ $t }}" {{ old('court_type') === $t ? 'selected' : '' }}>{{ $t }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="vp-field">
                    <label class="vp-label">Jenis Permukaan</label>
                    <input type="text" name="surface" value="{{ old('surface', 'Mondo Supercourt WPT') }}" class="vp-input" required>
                </div>
            </div>
            <div class="vp-form-row">
                <div class="vp-field">
                    <label class="vp-label">Tarif Dasar / Jam (Rp)</label>
                    <input type="number" name="base_price" value="{{ old('base_price', 250000) }}" class="vp-input" required>
                </div>
                <div class="vp-field">
                    <label class="vp-label">Tambahan Jam Peak / Jam (Rp)</label>
                    <input type="number" name="peak_surcharge" value="{{ old('peak_surcharge', 50000) }}" class="vp-input" required>
                </div>
            </div>
            <div class="vp-field">
                <label class="vp-label">Status</label>
                <select name="status" class="vp-select" required>
                    <option value="active">Active (Siap Dibooking)</option>
                    <option value="maintenance">Maintenance</option>
                </select>
            </div>
            <div class="vp-field">
                <label class="vp-label">Fasilitas (pisahkan dengan koma)</label>
                <input type="text" name="facilities" value="{{ old('facilities') }}" class="vp-input" placeholder="Full AC, LED 800 Lux, Locker">
            </div>
            <div class="vp-field">
                <label class="vp-label">Deskripsi</label>
                <textarea name="description" rows="3" class="vp-textarea">{{ old('description') }}</textarea>
            </div>
            <button type="submit" class="vp-btn vp-btn-orange vp-btn-lg">Simpan Lapangan</button>
        </form>
    </div>
</main>
@endsection

@extends('layouts.app')
@section('title', 'Edit ' . $court->name)

@section('content')
<main class="vp-container vp-main" style="max-width:720px;">
    <div class="vp-page-head">
        <div>
            <h1 class="vp-page-title">Edit Lapangan</h1>
            <p class="vp-page-sub vp-mono">{{ $court->code }} — {{ $court->name }}</p>
        </div>
        <a href="{{ route('courts.index') }}" class="vp-btn vp-btn-outline">&larr; Kembali</a>
    </div>

    <div class="vp-card">
        <form method="POST" action="{{ route('courts.update', $court->id) }}">
            @csrf @method('PUT')
            <div class="vp-form-row">
                <div class="vp-field">
                    <label class="vp-label">Kode Lapangan</label>
                    <input type="text" name="code" value="{{ old('code', $court->code) }}" class="vp-input vp-mono" required>
                </div>
                <div class="vp-field">
                    <label class="vp-label">Nama Lapangan</label>
                    <input type="text" name="name" value="{{ old('name', $court->name) }}" class="vp-input" required>
                </div>
            </div>
            <div class="vp-form-row">
                <div class="vp-field">
                    <label class="vp-label">Tipe Arena</label>
                    <select name="court_type" class="vp-select" required>
                        @foreach (['Indoor Panoramic', 'Indoor Classic', 'Outdoor Roofed', 'Championship'] as $t)
                            <option value="{{ $t }}" {{ old('court_type', $court->court_type) === $t ? 'selected' : '' }}>{{ $t }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="vp-field">
                    <label class="vp-label">Jenis Permukaan</label>
                    <input type="text" name="surface" value="{{ old('surface', $court->surface) }}" class="vp-input" required>
                </div>
            </div>
            <div class="vp-form-row">
                <div class="vp-field">
                    <label class="vp-label">Tarif Dasar / Jam (Rp)</label>
                    <input type="number" name="base_price" value="{{ old('base_price', $court->base_price) }}" class="vp-input" required>
                </div>
                <div class="vp-field">
                    <label class="vp-label">Tambahan Jam Peak / Jam (Rp)</label>
                    <input type="number" name="peak_surcharge" value="{{ old('peak_surcharge', $court->peak_surcharge) }}" class="vp-input" required>
                </div>
            </div>
            <div class="vp-field">
                <label class="vp-label">Status</label>
                <select name="status" class="vp-select" required>
                    <option value="active" {{ old('status', $court->status) === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="maintenance" {{ old('status', $court->status) === 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                </select>
            </div>
            <div class="vp-field">
                <label class="vp-label">Fasilitas</label>
                <input type="text" name="facilities" value="{{ old('facilities', $court->facilities) }}" class="vp-input">
            </div>
            <div class="vp-field">
                <label class="vp-label">Deskripsi</label>
                <textarea name="description" rows="3" class="vp-textarea">{{ old('description', $court->description) }}</textarea>
            </div>
            <div style="display:flex; justify-content:space-between; align-items:center;">
                <button type="submit" class="vp-btn vp-btn-orange">Simpan Perubahan</button>
            </div>
        </form>

        <form method="POST" action="{{ route('courts.destroy', $court->id) }}" onsubmit="return confirm('Hapus lapangan ini beserta jadwal terkait?');" style="margin-top:18px; padding-top:16px; border-top:1px solid var(--vp-border); text-align:right;">
            @csrf @method('DELETE')
            <button type="submit" class="vp-btn vp-btn-danger vp-btn-sm">Hapus Lapangan</button>
        </form>
    </div>
</main>
@endsection

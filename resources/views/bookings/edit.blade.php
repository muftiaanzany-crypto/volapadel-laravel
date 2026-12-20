@extends('layouts.app')
@section('title', 'Edit Reservasi ' . $booking->booking_code)

@section('content')
<main class="vp-container vp-main" style="max-width:760px;">
    <div class="vp-page-head">
        <div>
            <h1 class="vp-page-title">Edit Reservasi</h1>
            <p class="vp-page-sub vp-mono">{{ $booking->booking_code }}</p>
        </div>
        <a href="{{ route('bookings.show', $booking->id) }}" class="vp-btn vp-btn-outline">&larr; Kembali</a>
    </div>

    <div class="vp-card">
        <form method="POST" action="{{ route('bookings.update', $booking->id) }}">
            @csrf @method('PUT')

            <div class="vp-form-row">
                <div class="vp-field">
                    <label class="vp-label">Lapangan</label>
                    <select name="court_id" class="vp-select" required>
                        @foreach ($courts as $c)
                            <option value="{{ $c->id }}" {{ old('court_id', $booking->court_id) == $c->id ? 'selected' : '' }}>{{ $c->code }} — {{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="vp-field">
                    <label class="vp-label">Tanggal Main</label>
                    <input type="date" name="booking_date" value="{{ old('booking_date', $booking->booking_date->format('Y-m-d')) }}" class="vp-input" required>
                </div>
            </div>

            <div class="vp-form-row">
                <div class="vp-field">
                    <label class="vp-label">Jam Mulai</label>
                    <select name="start_hour" class="vp-select" required>
                        @foreach ($hours as $h)
                            <option value="{{ $h }}" {{ (int) old('start_hour', $booking->start_hour) === $h ? 'selected' : '' }}>{{ sprintf('%02d:00', $h) }}</option>
                        @endforeach
                    </select>
                    @error('start_hour') <span class="vp-error">{{ $message }}</span> @enderror
                </div>
                <div class="vp-field">
                    <label class="vp-label">Durasi (Jam)</label>
                    <select name="duration_hours" class="vp-select" required>
                        @foreach ([1, 2, 3, 4] as $d)
                            <option value="{{ $d }}" {{ (int) old('duration_hours', $booking->duration_hours) === $d ? 'selected' : '' }}>{{ $d }} Jam</option>
                        @endforeach
                    </select>
                    @error('duration_hours') <span class="vp-error">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="vp-form-row">
                <div class="vp-field">
                    <label class="vp-label">Nama Pemesan</label>
                    <input type="text" name="player_name" value="{{ old('player_name', $booking->player_name) }}" class="vp-input" required>
                </div>
                <div class="vp-field">
                    <label class="vp-label">No. WhatsApp</label>
                    <input type="text" name="player_phone" value="{{ old('player_phone', $booking->player_phone) }}" class="vp-input" required>
                </div>
            </div>

            <div class="vp-form-row">
                <div class="vp-field">
                    <label class="vp-label">Email</label>
                    <input type="email" name="player_email" value="{{ old('player_email', $booking->player_email) }}" class="vp-input" required>
                </div>
                <div class="vp-field">
                    <label class="vp-label">Pelatih</label>
                    <select name="coach_id" class="vp-select">
                        <option value="">— Tanpa Pelatih —</option>
                        @foreach ($coaches as $coach)
                            <option value="{{ $coach->id }}" {{ old('coach_id', $booking->coach_id) == $coach->id ? 'selected' : '' }}>{{ $coach->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="vp-field">
                <label class="vp-label">Status Reservasi</label>
                <select name="status" class="vp-select" required>
                    @foreach (\App\Models\Booking::STATUS_META as $k => $m)
                        <option value="{{ $k }}" {{ old('status', $booking->status) === $k ? 'selected' : '' }}>{{ $m['label'] }}</option>
                    @endforeach
                </select>
            </div>

            <div class="vp-field">
                <label class="vp-label">Catatan</label>
                <textarea name="notes" rows="2" class="vp-textarea">{{ old('notes', $booking->notes) }}</textarea>
            </div>

            <div style="display:flex; justify-content:flex-end; gap:10px;">
                <a href="{{ route('bookings.show', $booking->id) }}" class="vp-btn vp-btn-outline">Batal</a>
                <button type="submit" class="vp-btn vp-btn-orange">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</main>
@endsection

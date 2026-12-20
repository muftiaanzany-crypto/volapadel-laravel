# VolaPadel — Platform Reservasi & Booking Lapangan Padel (Laravel)

Aplikasi fullstack **Laravel** bertema **Navy & Oranye Minimalist** dengan logo bola padel kustom untuk reservasi lapangan padel, jadwal live, sewa perlengkapan, pelatih, promo, dan fitur komunitas **Open Match**.

## Akun Demo
- **Admin Klub**: `admin@volapadel.id` / `admin123`
- **Member Pemain**: `rizky@volapadel.id` / `player123`

## Kode Promo Aktif
- `PADELNEW` — Diskon 15% (min. Rp 200.000)
- `MORNING25` — Potongan Rp 25.000 (min. Rp 150.000)
- `VOLAPRO` — Diskon 10% (min. Rp 300.000)

## Cara Menjalankan di CMD (Windows)
```cmd
cd C:\Users\Acer\.gemini\antigravity\scratch\volapadel-laravel
php artisan migrate --seed
php artisan serve
```
Buka **`http://127.0.0.1:8000`** di browser.

> Default menggunakan **SQLite** sehingga langsung berjalan tanpa perlu menyalakan XAMPP MySQL. Untuk beralih ke MySQL XAMPP, ubah `DB_CONNECTION=mysql` dan isi konfigurasi `DB_*` di `.env`.

<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\BookingEquipment;
use App\Models\Coach;
use App\Models\Court;
use App\Models\Equipment;
use App\Models\OpenMatchPlayer;
use App\Models\PromoCode;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin & Pemain Demo
        $admin = User::create([
            'name' => 'Raka Mahendra',
            'email' => 'admin@volapadel.id',
            'phone' => '0811-8800-1122',
            'role' => 'admin',
            'skill_level' => 'Pro',
            'loyalty_points' => 1250,
            'password' => Hash::make('admin123'),
        ]);

        $rizky = User::create([
            'name' => 'Rizky Pratama',
            'email' => 'rizky@volapadel.id',
            'phone' => '0812-3456-7890',
            'role' => 'player',
            'skill_level' => 'Intermediate',
            'loyalty_points' => 420,
            'password' => Hash::make('player123'),
        ]);

        $nadia = User::create([
            'name' => 'Nadia Kusuma',
            'email' => 'nadia@volapadel.id',
            'phone' => '0813-9900-4455',
            'role' => 'player',
            'skill_level' => 'Advanced',
            'loyalty_points' => 680,
            'password' => Hash::make('player123'),
        ]);

        $bima = User::create([
            'name' => 'Bima Santoso',
            'email' => 'bima@volapadel.id',
            'phone' => '0815-7722-3311',
            'role' => 'player',
            'skill_level' => 'Beginner',
            'loyalty_points' => 160,
            'password' => Hash::make('player123'),
        ]);

        // 2. Lapangan Padel
        $c1 = Court::create([
            'code' => 'VP-01',
            'name' => 'Court 1 · Panoramic Center',
            'court_type' => 'Indoor Panoramic',
            'surface' => 'Mondo Supercourt WPT',
            'base_price' => 280000,
            'peak_surcharge' => 60000,
            'status' => 'active',
            'facilities' => 'Full AC, Kaca Panoramic 12mm, LED 800 Lux, Tribun Mini, Locker',
            'description' => 'Lapangan indoor utama dengan kaca tempered full-panoramic bebas pilar sudut dan pencahayaan standar turnamen.',
        ]);

        $c2 = Court::create([
            'code' => 'VP-02',
            'name' => 'Court 2 · Navy Glass Arena',
            'court_type' => 'Indoor Panoramic',
            'surface' => 'Blue Pro Turf WPT',
            'base_price' => 260000,
            'peak_surcharge' => 50000,
            'status' => 'active',
            'facilities' => 'Full AC, LED Anti-Glare, Bangku Pemain, Air Minum Refill',
            'description' => 'Lapangan berkarpet biru navy dengan pantulan bola konsisten, favorit untuk sesi sparring dan open match kompetitif.',
        ]);

        $c3 = Court::create([
            'code' => 'VP-03',
            'name' => 'Court 3 · Vola Classic Indoor',
            'court_type' => 'Indoor Classic',
            'surface' => 'Textured Mondo Blue',
            'base_price' => 230000,
            'peak_surcharge' => 50000,
            'status' => 'active',
            'facilities' => 'Ventilasi Sirkulasi, LED 650 Lux, Area Pemanasan, Locker',
            'description' => 'Pilihan ideal untuk latihan harian, sesi coaching pemula, dan permainan santai bersama teman kantor.',
        ]);

        $c4 = Court::create([
            'code' => 'VP-04',
            'name' => 'Court 4 · Sunset Roofed',
            'court_type' => 'Outdoor Roofed',
            'surface' => 'All-Weather Mondo Turf',
            'base_price' => 200000,
            'peak_surcharge' => 45000,
            'status' => 'active',
            'facilities' => 'Kanopi Tinggi 11m, Sirkulasi Udara Alami, Cafe Lounge, Shower',
            'description' => 'Lapangan semi-outdoor beratap tinggi dengan angin sejuk sore hari dan akses langsung ke coffee bar VolaPadel.',
        ]);

        $c5 = Court::create([
            'code' => 'VP-05',
            'name' => 'Court 5 · Championship Show',
            'court_type' => 'Championship',
            'surface' => 'Premier Padel Official Turf',
            'base_price' => 350000,
            'peak_surcharge' => 75000,
            'status' => 'active',
            'facilities' => 'Full AC, Run-Out Play Zone, Digital Scoreboard, Kamera Replay, VIP Lounge',
            'description' => 'Lapangan flagship standar kompetisi internasional lengkap dengan zona keluar-lapangan dan scoreboard digital.',
        ]);

        // 3. Sewa Perlengkapan Padel
        $eqVertex = Equipment::create([
            'name' => 'Raket Bullpadel Vertex 04',
            'category' => 'Raket',
            'rental_price' => 65000,
            'stock' => 12,
            'description' => 'Raket carbon diamond untuk power smash dan akurasi tinggi.',
        ]);

        $eqHead = Equipment::create([
            'name' => 'Raket Head Speed Motion',
            'category' => 'Raket',
            'rental_price' => 55000,
            'stock' => 16,
            'description' => 'Raket teardrop ringan & seimbang, cocok untuk semua level pemain.',
        ]);

        $eqBall = Equipment::create([
            'name' => 'Tabung Bola Head Padel Pro (3 pcs)',
            'category' => 'Bola',
            'rental_price' => 45000,
            'stock' => 40,
            'description' => 'Tabung bola padel baru bertekanan standar FIP (1 tabung isi 3 bola).',
        ]);

        $eqGrip = Equipment::create([
            'name' => 'Overgrip Wilson Pro Comfort',
            'category' => 'Aksesori',
            'rental_price' => 25000,
            'stock' => 35,
            'description' => 'Overgrip anti-slip nyaman dipasang langsung sebelum bertanding.',
        ]);

        $eqPack = Equipment::create([
            'name' => 'Refresh Pack (Handuk + 2 Isotonik)',
            'category' => 'Aksesori',
            'rental_price' => 35000,
            'stock' => 25,
            'description' => 'Handuk microfiber dingin dan 2 botol minuman elektrolit.',
        ]);

        // 4. Pelatih Padel Tersertifikasi
        $coachMateo = Coach::create([
            'name' => 'Coach Mateo Alvarez',
            'certification' => 'FIP Level 2 Certified',
            'specialty' => 'Bandeja, Vibora & Net Volley',
            'hourly_fee' => 250000,
            'rating' => 5.0,
            'bio' => 'Mantan pelatih akademi Madrid dengan 9 tahun pengalaman membina pemain klub dan kompetisi.',
        ]);

        $coachDina = Coach::create([
            'name' => 'Coach Dina Larasati',
            'certification' => 'PPA Pro Coach Indonesia',
            'specialty' => 'Beginner Fundamentals & Footwork',
            'hourly_fee' => 180000,
            'rating' => 4.9,
            'bio' => 'Spesialis membangun teknik dasar, positioning kaca belakang, dan ritme rally untuk pemula.',
        ]);

        $coachKevin = Coach::create([
            'name' => 'Coach Kevin Wijaya',
            'certification' => 'RPT Padel Instructor',
            'specialty' => 'Doubles Tactics & Match Play',
            'hourly_fee' => 210000,
            'rating' => 4.8,
            'bio' => 'Fokus pada strategi pasangan ganda, transisi bertahan ke menyerang, dan manajemen poin krusial.',
        ]);

        // 5. Kode Promo
        PromoCode::create([
            'code' => 'PADELNEW',
            'label' => 'Diskon 15% Member Baru',
            'discount_type' => 'percent',
            'discount_value' => 15,
            'min_subtotal' => 200000,
            'is_active' => true,
        ]);

        PromoCode::create([
            'code' => 'MORNING25',
            'label' => 'Potongan Rp 25.000 Main Pagi',
            'discount_type' => 'fixed',
            'discount_value' => 25000,
            'min_subtotal' => 150000,
            'is_active' => true,
        ]);

        PromoCode::create([
            'code' => 'VOLAPRO',
            'label' => 'Diskon 10% Komunitas VolaPadel',
            'discount_type' => 'percent',
            'discount_value' => 10,
            'min_subtotal' => 300000,
            'is_active' => true,
        ]);

        // 6. Reservasi & Open Match Sample (Hari Ini & Besok)
        $today = Carbon::today()->format('Y-m-d');
        $tomorrow = Carbon::tomorrow()->format('Y-m-d');

        // Booking 1: Today 08:00-10:00, Court 1, Completed
        $b1Cost = $c1->calculateCourtCost($today, 8, 2);
        $b1 = Booking::create([
            'booking_code' => Booking::generateCode($today),
            'user_id' => $nadia->id,
            'court_id' => $c1->id,
            'coach_id' => $coachMateo->id,
            'player_name' => $nadia->name,
            'player_phone' => $nadia->phone,
            'player_email' => $nadia->email,
            'booking_date' => $today,
            'start_hour' => 8,
            'duration_hours' => 2,
            'end_hour' => 10,
            'is_peak_rate' => $b1Cost['is_peak_rate'],
            'court_subtotal' => $b1Cost['subtotal'],
            'equipment_subtotal' => 45000,
            'coach_subtotal' => $coachMateo->hourly_fee * 2,
            'promo_code' => null,
            'discount_amount' => 0,
            'total_price' => $b1Cost['subtotal'] + 45000 + ($coachMateo->hourly_fee * 2),
            'payment_method' => 'QRIS',
            'status' => 'completed',
            'checked_in_at' => Carbon::today()->setTime(7, 52),
            'is_open_match' => false,
            'notes' => 'Sesi private latihan bandeja & smash kaca.',
        ]);
        BookingEquipment::create([
            'booking_id' => $b1->id,
            'equipment_id' => $eqBall->id,
            'quantity' => 1,
            'unit_price' => $eqBall->rental_price,
            'subtotal' => $eqBall->rental_price,
        ]);

        // Booking 2: Today 10:00-12:00, Court 2, Playing (Checked-in)
        $b2Cost = $c2->calculateCourtCost($today, 10, 2);
        $b2 = Booking::create([
            'booking_code' => Booking::generateCode($today),
            'user_id' => $rizky->id,
            'court_id' => $c2->id,
            'coach_id' => null,
            'player_name' => $rizky->name,
            'player_phone' => $rizky->phone,
            'player_email' => $rizky->email,
            'booking_date' => $today,
            'start_hour' => 10,
            'duration_hours' => 2,
            'end_hour' => 12,
            'is_peak_rate' => $b2Cost['is_peak_rate'],
            'court_subtotal' => $b2Cost['subtotal'],
            'equipment_subtotal' => 110000,
            'coach_subtotal' => 0,
            'promo_code' => 'MORNING25',
            'discount_amount' => 25000,
            'total_price' => $b2Cost['subtotal'] + 110000 - 25000,
            'payment_method' => 'QRIS',
            'status' => 'playing',
            'checked_in_at' => Carbon::today()->setTime(9, 55),
            'is_open_match' => false,
            'notes' => 'Sparring 4 orang kantor.',
        ]);
        BookingEquipment::create([
            'booking_id' => $b2->id,
            'equipment_id' => $eqHead->id,
            'quantity' => 2,
            'unit_price' => $eqHead->rental_price,
            'subtotal' => $eqHead->rental_price * 2,
        ]);

        // Booking 3: Today 17:00-19:00, Court 1, OPEN MATCH (Confirmed, 2/4 players)
        $b3Cost = $c1->calculateCourtCost($today, 17, 2);
        $b3 = Booking::create([
            'booking_code' => Booking::generateCode($today),
            'user_id' => $rizky->id,
            'court_id' => $c1->id,
            'coach_id' => null,
            'player_name' => $rizky->name,
            'player_phone' => $rizky->phone,
            'player_email' => $rizky->email,
            'booking_date' => $today,
            'start_hour' => 17,
            'duration_hours' => 2,
            'end_hour' => 19,
            'is_peak_rate' => $b3Cost['is_peak_rate'],
            'court_subtotal' => $b3Cost['subtotal'],
            'equipment_subtotal' => 45000,
            'coach_subtotal' => 0,
            'promo_code' => null,
            'discount_amount' => 0,
            'total_price' => $b3Cost['subtotal'] + 45000,
            'payment_method' => 'Transfer Bank',
            'status' => 'confirmed',
            'is_open_match' => true,
            'match_level' => 'Intermediate',
            'max_players' => 4,
            'notes' => 'Cari 2 partner lagi untuk Americano santai tapi seru!',
        ]);
        BookingEquipment::create([
            'booking_id' => $b3->id,
            'equipment_id' => $eqBall->id,
            'quantity' => 1,
            'unit_price' => $eqBall->rental_price,
            'subtotal' => $eqBall->rental_price,
        ]);
        OpenMatchPlayer::create([
            'booking_id' => $b3->id,
            'user_id' => $rizky->id,
            'player_name' => $rizky->name,
            'player_phone' => $rizky->phone,
            'skill_level' => 'Intermediate',
            'is_host' => true,
        ]);
        OpenMatchPlayer::create([
            'booking_id' => $b3->id,
            'user_id' => $nadia->id,
            'player_name' => $nadia->name,
            'player_phone' => $nadia->phone,
            'skill_level' => 'Advanced',
            'is_host' => false,
        ]);

        // Booking 4: Today 19:00-21:00, Court 5 Championship, OPEN MATCH (Confirmed, 3/4 players)
        $b4Cost = $c5->calculateCourtCost($today, 19, 2);
        $b4 = Booking::create([
            'booking_code' => Booking::generateCode($today),
            'user_id' => $nadia->id,
            'court_id' => $c5->id,
            'coach_id' => null,
            'player_name' => $nadia->name,
            'player_phone' => $nadia->phone,
            'player_email' => $nadia->email,
            'booking_date' => $today,
            'start_hour' => 19,
            'duration_hours' => 2,
            'end_hour' => 21,
            'is_peak_rate' => $b4Cost['is_peak_rate'],
            'court_subtotal' => $b4Cost['subtotal'],
            'equipment_subtotal' => 70000,
            'coach_subtotal' => 0,
            'promo_code' => 'VOLAPRO',
            'discount_amount' => (int) round(($b4Cost['subtotal'] + 70000) * 0.1),
            'total_price' => ($b4Cost['subtotal'] + 70000) - (int) round(($b4Cost['subtotal'] + 70000) * 0.1),
            'payment_method' => 'QRIS',
            'status' => 'confirmed',
            'is_open_match' => true,
            'match_level' => 'Advanced',
            'max_players' => 4,
            'notes' => 'Butuh 1 pemain lagi level Advanced/Pro untuk best-of-3 set.',
        ]);
        BookingEquipment::create([
            'booking_id' => $b4->id,
            'equipment_id' => $eqPack->id,
            'quantity' => 2,
            'unit_price' => $eqPack->rental_price,
            'subtotal' => $eqPack->rental_price * 2,
        ]);
        OpenMatchPlayer::create([
            'booking_id' => $b4->id,
            'user_id' => $nadia->id,
            'player_name' => $nadia->name,
            'player_phone' => $nadia->phone,
            'skill_level' => 'Advanced',
            'is_host' => true,
        ]);
        OpenMatchPlayer::create([
            'booking_id' => $b4->id,
            'user_id' => $admin->id,
            'player_name' => $admin->name,
            'player_phone' => $admin->phone,
            'skill_level' => 'Pro',
            'is_host' => false,
        ]);
        OpenMatchPlayer::create([
            'booking_id' => $b4->id,
            'user_id' => null,
            'player_name' => 'Farhan Alfarizi',
            'player_phone' => '0818-2211-9090',
            'skill_level' => 'Advanced',
            'is_host' => false,
        ]);

        // Booking 5: Today 16:00-18:00, Court 4 Sunset, Pending Payment
        $b5Cost = $c4->calculateCourtCost($today, 16, 2);
        $b5 = Booking::create([
            'booking_code' => Booking::generateCode($today),
            'user_id' => $bima->id,
            'court_id' => $c4->id,
            'coach_id' => $coachDina->id,
            'player_name' => $bima->name,
            'player_phone' => $bima->phone,
            'player_email' => $bima->email,
            'booking_date' => $today,
            'start_hour' => 16,
            'duration_hours' => 2,
            'end_hour' => 18,
            'is_peak_rate' => $b5Cost['is_peak_rate'],
            'court_subtotal' => $b5Cost['subtotal'],
            'equipment_subtotal' => 130000,
            'coach_subtotal' => $coachDina->hourly_fee * 2,
            'promo_code' => null,
            'discount_amount' => 0,
            'total_price' => $b5Cost['subtotal'] + 130000 + ($coachDina->hourly_fee * 2),
            'payment_method' => 'Bayar di Lokasi',
            'status' => 'pending',
            'is_open_match' => false,
            'notes' => 'Sesi perdana belajar padel bersama Coach Dina.',
        ]);
        BookingEquipment::create([
            'booking_id' => $b5->id,
            'equipment_id' => $eqVertex->id,
            'quantity' => 2,
            'unit_price' => $eqVertex->rental_price,
            'subtotal' => $eqVertex->rental_price * 2,
        ]);

        // Booking 6: Tomorrow 09:00-11:00, Court 3 Classic, OPEN MATCH Beginner (1/4 players)
        $b6Cost = $c3->calculateCourtCost($tomorrow, 9, 2);
        $b6 = Booking::create([
            'booking_code' => Booking::generateCode($tomorrow),
            'user_id' => $bima->id,
            'court_id' => $c3->id,
            'coach_id' => null,
            'player_name' => $bima->name,
            'player_phone' => $bima->phone,
            'player_email' => $bima->email,
            'booking_date' => $tomorrow,
            'start_hour' => 9,
            'duration_hours' => 2,
            'end_hour' => 11,
            'is_peak_rate' => $b6Cost['is_peak_rate'],
            'court_subtotal' => $b6Cost['subtotal'],
            'equipment_subtotal' => 45000,
            'coach_subtotal' => 0,
            'promo_code' => null,
            'discount_amount' => 0,
            'total_price' => $b6Cost['subtotal'] + 45000,
            'payment_method' => 'QRIS',
            'status' => 'confirmed',
            'is_open_match' => true,
            'match_level' => 'Beginner',
            'max_players' => 4,
            'notes' => 'Fun morning rally ramah pemula, semua welcome!',
        ]);
        BookingEquipment::create([
            'booking_id' => $b6->id,
            'equipment_id' => $eqBall->id,
            'quantity' => 1,
            'unit_price' => $eqBall->rental_price,
            'subtotal' => $eqBall->rental_price,
        ]);
        OpenMatchPlayer::create([
            'booking_id' => $b6->id,
            'user_id' => $bima->id,
            'player_name' => $bima->name,
            'player_phone' => $bima->phone,
            'skill_level' => 'Beginner',
            'is_host' => true,
        ]);
    }
}

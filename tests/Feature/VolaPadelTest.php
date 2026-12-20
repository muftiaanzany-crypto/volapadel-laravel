<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Court;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VolaPadelTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_public_pages_render_successfully(): void
    {
        $this->get('/')->assertOk()->assertSee('VolaPadel');
        $this->get('/lapangan')->assertOk()->assertSee('Panoramic Center');
        $this->get('/jadwal')->assertOk()->assertSee('Jadwal Live Lapangan');
        $this->get('/open-match')->assertOk()->assertSee('Open Match');
        $this->get('/perlengkapan')->assertOk()->assertSee('Bullpadel');
        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk();
    }

    public function test_admin_can_login_and_view_dashboard(): void
    {
        $this->post('/login', [
            'email' => 'admin@volapadel.id',
            'password' => 'admin123',
        ])->assertRedirect('/dashboard');

        $this->get('/dashboard')
            ->assertOk()
            ->assertSee('Dashboard Klub VolaPadel')
            ->assertSee('Okupansi Hari Ini');
    }

    public function test_player_can_create_booking_with_promo_and_conflict_is_blocked(): void
    {
        $player = User::where('email', 'rizky@volapadel.id')->firstOrFail();
        $court = Court::where('code', 'VP-03')->firstOrFail();
        $date = Carbon::today()->addDays(3)->format('Y-m-d');

        $response = $this->actingAs($player)->post('/reservasi', [
            'court_id' => $court->id,
            'booking_date' => $date,
            'start_hour' => 10,
            'duration_hours' => 2,
            'player_name' => $player->name,
            'player_phone' => $player->phone,
            'player_email' => $player->email,
            'payment_method' => 'QRIS',
            'promo_code' => 'PADELNEW',
            'is_open_match' => '1',
            'match_level' => 'Intermediate',
        ]);

        $booking = Booking::where('court_id', $court->id)->whereDate('booking_date', $date)->first();
        $this->assertNotNull($booking);
        $this->assertTrue($booking->is_open_match);
        $this->assertGreaterThan(0, $booking->discount_amount);
        $response->assertRedirect(route('bookings.show', $booking->id));

        $this->get(route('bookings.show', $booking->id))
            ->assertOk()
            ->assertSee($booking->booking_code)
            ->assertSee('VolaPadel Court Pass');

        // Bentrok jadwal pada slot yang sama harus ditolak
        $this->actingAs($player)->post('/reservasi', [
            'court_id' => $court->id,
            'booking_date' => $date,
            'start_hour' => 11,
            'duration_hours' => 1,
            'player_name' => $player->name,
            'player_phone' => $player->phone,
            'player_email' => $player->email,
            'payment_method' => 'QRIS',
        ])->assertSessionHasErrors('start_hour');
    }

    public function test_api_slots_and_promo_endpoints_return_valid_json(): void
    {
        $court = Court::firstOrFail();
        $this->getJson('/api/slots?court_id=' . $court->id . '&date=' . Carbon::today()->format('Y-m-d'))
            ->assertOk()
            ->assertJsonStructure(['court_id', 'base_price', 'peak_surcharge', 'booked_hours']);

        $this->getJson('/api/promo/check?code=PADELNEW&subtotal=400000')
            ->assertOk()
            ->assertJson(['valid' => true, 'code' => 'PADELNEW', 'discount' => 60000]);
    }
}

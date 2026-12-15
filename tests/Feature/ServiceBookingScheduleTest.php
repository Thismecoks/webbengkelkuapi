<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\ServiceBooking;
use App\Models\User;
use App\Services\BookingScheduleService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceBookingScheduleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_availability_endpoint_reflects_seeded_bookings_and_operating_hours(): void
    {
        $service = Service::where('slug', 'servis-rutin-10000-km')->firstOrFail();
        $date = now()->addDays(2)->format('Y-m-d');

        $response = $this->getJson("/api/services/availability?date={$date}&service_id={$service->id}");

        $response->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.date', $date)
            ->assertJsonPath('data.max_bays', BookingScheduleService::MAX_BAYS)
            ->assertJsonStructure([
                'data' => [
                    'operating_hours' => ['open', 'close', 'break_start', 'break_end'],
                    'slots',
                    'active_bookings',
                    'summary' => ['total_slots', 'available_slots', 'limited_slots', 'full_slots', 'next_available_slot'],
                ],
            ]);

        $slots = collect($response->json('data.slots'));
        $nineAmSlot = $slots->firstWhere('start_time', '09:00');
        $this->assertNotNull($nineAmSlot);
        $this->assertSame(1, $nineAmSlot['booked_count']);
        $this->assertSame('limited', $nineAmSlot['status']);
        $this->assertTrue($nineAmSlot['is_available']);
    }

    public function test_slot_becomes_full_after_max_bays_and_blocks_overbooking(): void
    {
        $service = Service::where('slug', 'servis-rutin-10000-km')->firstOrFail();
        $futureDate = Carbon::now(BookingScheduleService::TIMEZONE)->addDays(5)->format('Y-m-d');

        // Bay 1
        $this->postJson('/api/bookings', [
            'service_id' => $service->id,
            'booking_date' => $futureDate,
            'time_slot' => '09:00 - 10:30',
            'vehicle_info' => 'Toyota Yaris 2022 (B 1111 AAA)',
        ])->assertStatus(201);

        // Bay 2
        $this->postJson('/api/bookings', [
            'service_id' => $service->id,
            'booking_date' => $futureDate,
            'time_slot' => '09:00 - 10:30',
            'vehicle_info' => 'Honda City 2021 (B 2222 BBB)',
        ])->assertStatus(201);

        // Check availability shows 09:00 full AND 10:00 overlapping
        $avail = $this->getJson("/api/services/availability?date={$futureDate}&service_id={$service->id}")
            ->assertStatus(200);
        $slots = collect($avail->json('data.slots'));

        $nineAm = $slots->firstWhere('start_time', '09:00');
        $this->assertSame('full', $nineAm['status']);
        $this->assertFalse($nineAm['is_available']);
        $this->assertSame(0, $nineAm['remaining_capacity']);

        $tenAm = $slots->firstWhere('start_time', '10:00');
        $this->assertSame('full', $tenAm['status']);
        $this->assertFalse($tenAm['is_available']);

        // Bay 3 must be rejected
        $this->postJson('/api/bookings', [
            'service_id' => $service->id,
            'booking_date' => $futureDate,
            'time_slot' => '09:00 - 10:30',
            'vehicle_info' => 'Suzuki Ertiga 2020 (B 3333 CCC)',
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['time_slot']);
    }

    public function test_same_vehicle_cannot_double_book_overlapping_hours(): void
    {
        $service = Service::firstOrFail();
        $futureDate = Carbon::now(BookingScheduleService::TIMEZONE)->addDays(6)->format('Y-m-d');

        $this->postJson('/api/bookings', [
            'service_id' => $service->id,
            'booking_date' => $futureDate,
            'time_slot' => '13:00 - 14:30',
            'vehicle_info' => 'Mazda 3 2023 (B 7777 MZD)',
        ])->assertStatus(201);

        $this->postJson('/api/bookings', [
            'service_id' => $service->id,
            'booking_date' => $futureDate,
            'time_slot' => '14:00 - 15:30',
            'vehicle_info' => 'mazda 3 2023 (b 7777 mzd)',
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['time_slot']);
    }

    public function test_booking_outside_operating_hours_is_rejected(): void
    {
        $longService = Service::where('slug', 'poles-coating-eksterior')->firstOrFail();
        $futureDate = Carbon::now(BookingScheduleService::TIMEZONE)->addDays(7)->format('Y-m-d');

        $this->postJson('/api/bookings', [
            'service_id' => $longService->id,
            'booking_date' => $futureDate,
            'time_slot' => '16:00 - 20:00',
            'vehicle_info' => 'Honda Civic 2022 (B 8888 CVC)',
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['time_slot']);
    }

    public function test_customer_can_cancel_own_booking_and_free_slot_while_others_cannot(): void
    {
        $budi = User::where('email', 'budi@gmail.com')->firstOrFail();
        $siti = User::where('email', 'siti@gmail.com')->firstOrFail();
        $service = Service::firstOrFail();
        $futureDate = Carbon::now(BookingScheduleService::TIMEZONE)->addDays(8)->format('Y-m-d');

        $createRes = $this->actingAs($budi, 'sanctum')->postJson('/api/bookings', [
            'service_id' => $service->id,
            'booking_date' => $futureDate,
            'time_slot' => '09:00 - 10:30',
            'vehicle_info' => 'Toyota Avanza 2021 (B 1234 ABC)',
        ])->assertStatus(201);

        $bookingId = $createRes->json('data.id');

        // Siti cannot cancel Budi's booking
        $this->actingAs($siti, 'sanctum')
            ->patchJson("/api/bookings/{$bookingId}/cancel")
            ->assertStatus(403);

        // Budi cancels his booking
        $this->actingAs($budi, 'sanctum')
            ->patchJson("/api/bookings/{$bookingId}/cancel")
            ->assertStatus(200)
            ->assertJsonPath('data.status', 'Dibatalkan');

        // Slot 09:00 is back to 0 booked_count
        $avail = $this->getJson("/api/services/availability?date={$futureDate}&service_id={$service->id}")
            ->assertStatus(200);
        $nineAm = collect($avail->json('data.slots'))->firstWhere('start_time', '09:00');
        $this->assertSame(0, $nineAm['booked_count']);
        $this->assertSame('available', $nineAm['status']);

        $this->assertSame('Dibatalkan', ServiceBooking::findOrFail($bookingId)->status);
    }
}

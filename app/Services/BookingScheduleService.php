<?php

namespace App\Services;

use App\Models\Service;
use App\Models\ServiceBooking;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class BookingScheduleService
{
    public const TIMEZONE = 'Asia/Jakarta';

    public const MAX_BAYS = 2;

    /**
     * Booking statuses that actively occupy a workshop bay.
     *
     * @var array<int, string>
     */
    public const ACTIVE_STATUSES = [
        'Menunggu Konfirmasi',
        'Dikonfirmasi',
        'Sedang Dikerjakan',
    ];

    /**
     * Indonesian day names keyed by Carbon dayOfWeek (0 = Sunday .. 6 = Saturday).
     *
     * @var array<int, string>
     */
    private const DAY_NAMES = [
        0 => 'Minggu',
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
    ];

    /**
     * Get workshop operating hours for a given date.
     *
     * @return array{open: string, close: string, break_start: string, break_end: string, day_name: string}
     */
    public function getOperatingHours(Carbon $date): array
    {
        $dayOfWeek = $date->dayOfWeek;
        $dayName = self::DAY_NAMES[$dayOfWeek] ?? 'Hari Kerja';

        if ($dayOfWeek === Carbon::SUNDAY) {
            return [
                'open' => '09:00',
                'close' => '15:00',
                'break_start' => '12:00',
                'break_end' => '13:00',
                'day_name' => $dayName,
            ];
        }

        if ($dayOfWeek === Carbon::SATURDAY) {
            return [
                'open' => '08:00',
                'close' => '17:00',
                'break_start' => '12:00',
                'break_end' => '13:00',
                'day_name' => $dayName,
            ];
        }

        return [
            'open' => '08:00',
            'close' => '18:00',
            'break_start' => '12:00',
            'break_end' => '13:00',
            'day_name' => $dayName,
        ];
    }

    /**
     * Get current workshop open/closed status in Asia/Jakarta.
     *
     * @return array{is_open: bool, current_time: string, day_name: string, open: string, close: string, status_text: string}
     */
    public function getCurrentWorkshopStatus(): array
    {
        $now = Carbon::now(self::TIMEZONE);
        $hours = $this->getOperatingHours($now);

        $nowMinutes = $this->toMinutes($now->format('H:i'));
        $openMinutes = $this->toMinutes($hours['open']);
        $closeMinutes = $this->toMinutes($hours['close']);
        $breakStart = $this->toMinutes($hours['break_start']);
        $breakEnd = $this->toMinutes($hours['break_end']);

        $isOpen = $nowMinutes >= $openMinutes && $nowMinutes < $closeMinutes;
        $isBreak = $nowMinutes >= $breakStart && $nowMinutes < $breakEnd;

        $statusText = 'Tutup';
        if ($isOpen) {
            $statusText = $isBreak ? 'Istirahat (12:00 - 13:00)' : 'Buka Sekarang';
        }

        return [
            'is_open' => $isOpen,
            'is_break' => $isBreak,
            'current_time' => $now->format('H:i'),
            'day_name' => $hours['day_name'],
            'open' => $hours['open'],
            'close' => $hours['close'],
            'status_text' => $statusText,
        ];
    }

    /**
     * Build slot-by-slot availability for a specific date and optional service.
     *
     * @return array{
     *     date: string,
     *     day_name: string,
     *     is_today: bool,
     *     is_open: bool,
     *     operating_hours: array{open: string, close: string, break_start: string, break_end: string},
     *     workshop_status: array<string, mixed>,
     *     max_bays: int,
     *     service: array{id: int, name: string, duration_minutes: int, duration_text: string}|null,
     *     slots: array<int, array<string, mixed>>,
     *     active_bookings: array<int, array<string, mixed>>,
     *     summary: array{total_slots: int, available_slots: int, limited_slots: int, full_slots: int, next_available_slot: string|null}
     * }
     */
    public function getDailyAvailability(string $dateString, ?Service $service = null, ?int $currentUserId = null): array
    {
        $date = Carbon::parse($dateString, self::TIMEZONE)->startOfDay();
        $now = Carbon::now(self::TIMEZONE);
        $isToday = $date->isSameDay($now);
        $isPastDate = $date->lt($now->copy()->startOfDay());
        $hours = $this->getOperatingHours($date);

        $durationMinutes = $service ? max(30, $service->duration_minutes) : 90;

        $bookings = ServiceBooking::query()
            ->with('service:id,name,duration_minutes')
            ->whereDate('booking_date', $date->toDateString())
            ->whereIn('status', self::ACTIVE_STATUSES)
            ->orderBy('time_slot')
            ->get();

        $parsedBookings = $bookings->map(function (ServiceBooking $booking): array {
            [$startMin, $endMin] = $this->parseTimeSlotRange($booking->time_slot, $booking->service?->duration_minutes ?? 60);

            return [
                'id' => $booking->id,
                'user_id' => $booking->user_id,
                'time_slot' => $booking->time_slot,
                'service_name' => $booking->service?->name ?? 'Layanan Servis',
                'status' => $booking->status,
                'start_minutes' => $startMin,
                'end_minutes' => $endMin,
            ];
        });

        $openMin = $this->toMinutes($hours['open']);
        $closeMin = $this->toMinutes($hours['close']);
        $breakStartMin = $this->toMinutes($hours['break_start']);
        $breakEndMin = $this->toMinutes($hours['break_end']);
        $nowMin = $this->toMinutes($now->format('H:i'));

        $slots = [];
        $availableCount = 0;
        $limitedCount = 0;
        $fullCount = 0;
        $nextAvailable = null;

        for ($startMin = $openMin; $startMin < $closeMin; $startMin += 60) {
            if ($startMin >= $breakStartMin && $startMin < $breakEndMin) {
                continue;
            }

            $endMin = $startMin + $durationMinutes;
            $startTime = $this->formatMinutes($startMin);
            $endTime = $this->formatMinutes($endMin);
            $timeSlot = "{$startTime} - {$endTime}";

            $overlapping = $parsedBookings->filter(
                fn (array $b): bool => $b['start_minutes'] !== null
                    && $b['end_minutes'] !== null
                    && $startMin < $b['end_minutes']
                    && $endMin > $b['start_minutes']
            );

            $bookedCount = $overlapping->count();
            $remaining = max(0, self::MAX_BAYS - $bookedCount);
            $isBookedByMe = $currentUserId !== null && $overlapping->contains(fn (array $b): bool => $b['user_id'] === $currentUserId);

            $status = 'available';
            $isAvailable = true;
            $reason = null;

            if ($isPastDate || ($isToday && $startMin <= $nowMin)) {
                $status = 'past';
                $isAvailable = false;
                $reason = 'Jam sudah terlewat';
            } elseif ($endMin > $closeMin) {
                $status = 'outside_hours';
                $isAvailable = false;
                $reason = "Melebihi jam tutup ({$hours['close']})";
            } elseif ($bookedCount >= self::MAX_BAYS) {
                $status = 'full';
                $isAvailable = false;
                $reason = 'Semua pit mekanik sudah dibooking';
                $fullCount++;
            } elseif ($bookedCount > 0) {
                $status = 'limited';
                $isAvailable = true;
                $limitedCount++;
                $availableCount++;
            } else {
                $availableCount++;
            }

            if ($isAvailable && $nextAvailable === null) {
                $nextAvailable = $timeSlot;
            }

            $slots[] = [
                'start_time' => $startTime,
                'end_time' => $endTime,
                'time_slot' => $timeSlot,
                'period' => $this->getPeriodLabel($startMin),
                'booked_count' => $bookedCount,
                'max_capacity' => self::MAX_BAYS,
                'remaining_capacity' => $remaining,
                'status' => $status,
                'is_available' => $isAvailable,
                'is_booked_by_me' => $isBookedByMe,
                'reason' => $reason,
                'overlapping_services' => $overlapping->pluck('service_name')->values()->all(),
            ];
        }

        $activeBookings = $parsedBookings->map(fn (array $b, int $index): array => [
            'bay_number' => ($index % self::MAX_BAYS) + 1,
            'time_slot' => $b['time_slot'],
            'service_name' => $b['service_name'],
            'status' => $b['status'],
            'is_mine' => $currentUserId !== null && $b['user_id'] === $currentUserId,
        ])->values()->all();

        return [
            'date' => $date->toDateString(),
            'day_name' => $hours['day_name'],
            'is_today' => $isToday,
            'is_open' => ! $isPastDate,
            'operating_hours' => [
                'open' => $hours['open'],
                'close' => $hours['close'],
                'break_start' => $hours['break_start'],
                'break_end' => $hours['break_end'],
            ],
            'workshop_status' => $this->getCurrentWorkshopStatus(),
            'max_bays' => self::MAX_BAYS,
            'service' => $service ? [
                'id' => $service->id,
                'name' => $service->name,
                'duration_minutes' => $service->duration_minutes,
                'duration_text' => $service->duration_text,
            ] : null,
            'slots' => $slots,
            'active_bookings' => $activeBookings,
            'summary' => [
                'total_slots' => count($slots),
                'available_slots' => $availableCount,
                'limited_slots' => $limitedCount,
                'full_slots' => $fullCount,
                'next_available_slot' => $nextAvailable,
            ],
        ];
    }

    /**
     * Validate that a requested date and time slot can be booked right now.
     *
     * @throws ValidationException
     */
    public function ensureSlotIsBookable(
        string $dateString,
        string $timeSlot,
        Service $service,
        ?int $userId = null,
        ?string $vehicleInfo = null
    ): void {
        $now = Carbon::now(self::TIMEZONE);
        $date = Carbon::parse($dateString, self::TIMEZONE)->startOfDay();
        $today = $now->copy()->startOfDay();

        if ($date->lt($today)) {
            throw ValidationException::withMessages([
                'booking_date' => ['Tanggal booking tidak boleh di masa lalu.'],
            ]);
        }

        [$startMin, $endMin] = $this->parseTimeSlotRange($timeSlot, $service->duration_minutes);
        if ($startMin === null || $endMin === null || $endMin <= $startMin) {
            throw ValidationException::withMessages([
                'time_slot' => ['Format slot waktu tidak valid. Gunakan format HH:MM - HH:MM.'],
            ]);
        }

        $hours = $this->getOperatingHours($date);
        $openMin = $this->toMinutes($hours['open']);
        $closeMin = $this->toMinutes($hours['close']);

        if ($startMin < $openMin || $endMin > $closeMin) {
            throw ValidationException::withMessages([
                'time_slot' => ["Slot waktu di luar jam operasional hari {$hours['day_name']} ({$hours['open']} - {$hours['close']})."],
            ]);
        }

        if ($date->isSameDay($now) && $startMin <= $this->toMinutes($now->format('H:i'))) {
            throw ValidationException::withMessages([
                'time_slot' => ['Jam yang dipilih sudah terlewat untuk hari ini. Silakan pilih jam lain.'],
            ]);
        }

        $activeBookings = $this->getActiveBookingsForDate($date->toDateString());
        $overlappingCount = 0;

        foreach ($activeBookings as $existing) {
            [$exStart, $exEnd] = $this->parseTimeSlotRange($existing->time_slot, $existing->service?->duration_minutes ?? 60);
            if ($exStart === null || $exEnd === null) {
                continue;
            }

            if ($startMin < $exEnd && $endMin > $exStart) {
                $overlappingCount++;

                if ($vehicleInfo !== null && strcasecmp(trim($existing->vehicle_info), trim($vehicleInfo)) === 0) {
                    throw ValidationException::withMessages([
                        'time_slot' => ['Kendaraan ini sudah memiliki jadwal servis aktif pada rentang jam tersebut.'],
                    ]);
                }

                if ($userId !== null && $existing->user_id === $userId && $existing->service_id === $service->id) {
                    throw ValidationException::withMessages([
                        'time_slot' => ['Anda sudah memiliki booking untuk layanan yang sama pada jam tersebut.'],
                    ]);
                }
            }
        }

        if ($overlappingCount >= self::MAX_BAYS) {
            throw ValidationException::withMessages([
                'time_slot' => ['Maaf, semua pit mekanik pada jam tersebut sudah dibooking. Silakan pilih jam atau tanggal lain.'],
            ]);
        }
    }

    /**
     * Fetch active bookings for a date.
     *
     * @return Collection<int, ServiceBooking>
     */
    private function getActiveBookingsForDate(string $dateString): Collection
    {
        return ServiceBooking::query()
            ->with('service:id,duration_minutes')
            ->whereDate('booking_date', $dateString)
            ->whereIn('status', self::ACTIVE_STATUSES)
            ->get();
    }

    /**
     * Parse a slot string like "09:00 - 10:30" or "09:00" into [startMinutes, endMinutes].
     *
     * @return array{0: int|null, 1: int|null}
     */
    public function parseTimeSlotRange(string $timeSlot, int $fallbackDurationMinutes = 60): array
    {
        if (preg_match('/(\d{1,2}):(\d{2})\s*-\s*(\d{1,2}):(\d{2})/', $timeSlot, $matches)) {
            $start = ((int) $matches[1]) * 60 + ((int) $matches[2]);
            $end = ((int) $matches[3]) * 60 + ((int) $matches[4]);

            return [$start, $end];
        }

        if (preg_match('/(\d{1,2}):(\d{2})/', $timeSlot, $matches)) {
            $start = ((int) $matches[1]) * 60 + ((int) $matches[2]);

            return [$start, $start + max(30, $fallbackDurationMinutes)];
        }

        return [null, null];
    }

    private function toMinutes(string $hhmm): int
    {
        [$h, $m] = array_map('intval', explode(':', $hhmm));

        return $h * 60 + $m;
    }

    private function formatMinutes(int $totalMinutes): string
    {
        $h = intdiv($totalMinutes, 60);
        $m = $totalMinutes % 60;

        return sprintf('%02d:%02d', $h, $m);
    }

    private function getPeriodLabel(int $startMinutes): string
    {
        if ($startMinutes < 12 * 60) {
            return 'Pagi';
        }
        if ($startMinutes < 15 * 60) {
            return 'Siang';
        }

        return 'Sore';
    }
}

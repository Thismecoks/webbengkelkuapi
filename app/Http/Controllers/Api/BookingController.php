<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\Service;
use App\Models\ServiceBooking;
use App\Services\BookingScheduleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function __construct(public BookingScheduleService $scheduleService) {}

    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $query = ServiceBooking::with(['service', 'user'])->latest();

        if (! $user || ! $user->is_admin) {
            $query->where('user_id', $user?->id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('date')) {
            $query->whereDate('booking_date', $request->input('date'));
        }

        $bookings = $query->get();

        return response()->json([
            'status' => 'success',
            'data' => $bookings,
            'total' => $bookings->count(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $user = $request->user('sanctum') ?? $request->user();

        $validated = $request->validate([
            'service_id' => ['required', 'exists:services,id'],
            'booking_date' => ['required', 'date'],
            'time_slot' => ['required', 'string'],
            'vehicle_info' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $service = Service::findOrFail($validated['service_id']);
        if (! $service->is_available) {
            return response()->json([
                'status' => 'error',
                'message' => 'Layanan servis ini sedang tidak tersedia.',
            ], 422);
        }

        $booking = DB::transaction(function () use ($validated, $service, $user): ServiceBooking {
            $this->scheduleService->ensureSlotIsBookable(
                $validated['booking_date'],
                $validated['time_slot'],
                $service,
                $user?->id,
                $validated['vehicle_info']
            );

            $bookingNumber = 'SVC'.now()->format('ymd').strtoupper(Str::random(4));

            $booking = ServiceBooking::create([
                'booking_number' => $bookingNumber,
                'user_id' => $user?->id,
                'service_id' => $service->id,
                'booking_date' => $validated['booking_date'],
                'time_slot' => $validated['time_slot'],
                'vehicle_info' => $validated['vehicle_info'],
                'status' => 'Menunggu Konfirmasi',
                'notes' => $validated['notes'] ?? null,
                'total_price' => $service->price,
            ]);

            if ($user) {
                Notification::create([
                    'user_id' => $user->id,
                    'title' => 'Booking Servis Berhasil Diajukan 📅',
                    'message' => "Booking #{$booking->booking_number} untuk {$service->name} pada {$validated['booking_date']} ({$validated['time_slot']}) berhasil diajukan.",
                    'type' => 'booking',
                ]);
            }

            return $booking;
        });

        return response()->json([
            'status' => 'success',
            'message' => 'Booking servis berhasil diajukan.',
            'data' => $booking->load('service'),
        ], 201);
    }

    public function show(ServiceBooking $booking): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data' => $booking->load(['service', 'user']),
        ]);
    }

    public function cancel(Request $request, ServiceBooking $booking): JsonResponse
    {
        $user = $request->user();
        if (! $user || (! $user->is_admin && $booking->user_id !== $user->id)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Anda tidak memiliki akses untuk membatalkan booking ini.',
            ], 403);
        }

        if (in_array($booking->status, ['Sedang Dikerjakan', 'Selesai', 'Dibatalkan'], true)) {
            return response()->json([
                'status' => 'error',
                'message' => "Booking berstatus {$booking->status} tidak dapat dibatalkan.",
            ], 422);
        }

        $booking->update(['status' => 'Dibatalkan']);

        if ($booking->user_id) {
            Notification::create([
                'user_id' => $booking->user_id,
                'title' => "Booking #{$booking->booking_number} Dibatalkan",
                'message' => 'Jadwal booking servis Anda telah dibatalkan dan slot pit kembali tersedia.',
                'type' => 'booking',
            ]);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Booking servis berhasil dibatalkan.',
            'data' => $booking->fresh(['service', 'user']),
        ]);
    }

    public function updateStatus(Request $request, ServiceBooking $booking): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', 'in:Menunggu Konfirmasi,Dikonfirmasi,Sedang Dikerjakan,Selesai,Dibatalkan'],
        ]);

        $booking->update(['status' => $validated['status']]);

        if ($booking->user_id) {
            Notification::create([
                'user_id' => $booking->user_id,
                'title' => "Status Booking Diperbarui: {$validated['status']}",
                'message' => "Booking #{$booking->booking_number} kini berstatus: {$validated['status']}.",
                'type' => 'booking',
            ]);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Status booking berhasil diubah.',
            'data' => $booking->fresh(['service', 'user']),
        ]);
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\Service;
use App\Models\ServiceBooking;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BookingController extends Controller
{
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

        $bookings = $query->get();

        return response()->json([
            'status' => 'success',
            'data' => $bookings,
            'total' => $bookings->count(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'service_id' => ['required', 'exists:services,id'],
            'booking_date' => ['required', 'date', 'after_or_equal:today'],
            'time_slot' => ['required', 'string'],
            'vehicle_info' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $service = Service::findOrFail($validated['service_id']);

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

        // Send notification if user logged in
        if ($user) {
            Notification::create([
                'user_id' => $user->id,
                'title' => 'Booking Servis Berhasil Diajukan 📅',
                'message' => "Booking #{$booking->booking_number} untuk {$service->name} telah berhasil diajukan. Kami akan segera mengonfirmasi jadwal Anda.",
                'type' => 'booking',
            ]);
        }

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

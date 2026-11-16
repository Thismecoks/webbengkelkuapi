<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Service;
use App\Models\ServiceBooking;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class AdminController extends Controller
{
    public function stats(): JsonResponse
    {
        $totalProducts = Product::count();
        $totalServices = Service::count();
        $totalOrders = Order::count();
        $totalBookings = ServiceBooking::count();
        $totalUsers = User::where('is_admin', false)->count();

        $totalRevenue = (float) Order::where('status', 'Selesai')->sum('total');

        $recentOrders = Order::with('items')->latest()->take(5)->get();
        $recentBookings = ServiceBooking::with('service')->latest()->take(5)->get();

        $ordersByStatus = Order::selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        $bookingsByStatus = ServiceBooking::selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        return response()->json([
            'status' => 'success',
            'data' => [
                'total_products' => $totalProducts,
                'total_services' => $totalServices,
                'total_orders' => $totalOrders,
                'total_bookings' => $totalBookings,
                'total_users' => $totalUsers,
                'total_revenue' => $totalRevenue,
                'recent_orders' => $recentOrders,
                'recent_bookings' => $recentBookings,
                'orders_by_status' => $ordersByStatus,
                'bookings_by_status' => $bookingsByStatus,
            ],
        ]);
    }

    public function users(): JsonResponse
    {
        $users = User::withCount(['orders', 'bookings', 'addresses'])
            ->latest()
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $users,
            'total' => $users->count(),
        ]);
    }
}

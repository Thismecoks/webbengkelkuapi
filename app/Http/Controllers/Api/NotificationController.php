<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $notifications = Notification::where(function ($q) use ($user) {
            $q->where('user_id', $user?->id)->orWhereNull('user_id');
        })->latest()->get();

        $unreadCount = $notifications->where('is_read', false)->count();

        return response()->json([
            'status' => 'success',
            'data' => $notifications,
            'unread_count' => $unreadCount,
        ]);
    }

    public function markAsRead(Request $request, ?int $id = null): JsonResponse
    {
        $user = $request->user();

        if ($id) {
            Notification::where('id', $id)
                ->where(fn ($q) => $q->where('user_id', $user->id)->orWhereNull('user_id'))
                ->update(['is_read' => true]);
        } else {
            Notification::where('user_id', $user->id)
                ->orWhereNull('user_id')
                ->update(['is_read' => true]);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Notifikasi ditandai telah dibaca.',
        ]);
    }
}

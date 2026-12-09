<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $notifications = $request->user()
            ->notifications()
            ->latest()
            ->paginate(10);

        return response()->json($notifications, 200);
    }

    public function markAsRead(Request $request,$id)
    {
        $notification = $request->user()
            ->notifications()->where('id',$id)->first();

        if (!$notification) {
            return response()->json([
                'message' => 'Notification not found.',
            ], 404);
        }

        if ($notification->read_at !== null) {
            return response()->json([
                'message' => 'Notification is already marked as read.',
            ], 409);
        }

        $notification->markAsRead();

        return response()->json([
            'message' => 'Notification marked as read'
        ], 200);
    }

    public function markAllAsRead(Request $request)
    {
        $updatedCount = $request->user()
            ->unreadNotifications()
            ->update(['read_at' => now()]);
            
        return response()->json([
            'message' => $updatedCount > 0
                ? 'All notifications marked as read successfully.'
                : 'There are no unread notifications.',
            'updated_count' => $updatedCount,
        ], 200);
    }
}

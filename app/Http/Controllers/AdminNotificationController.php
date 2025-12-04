<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UserNotification;
use Illuminate\Support\Facades\Auth;

class AdminNotificationController extends Controller
{
    public function index()
    {
        $notifications = UserNotification::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.notifications.index', compact('notifications'));
    }

    public function markAsRead($id)
    {
        $notif = UserNotification::where('user_id', Auth::id())
            ->where('id', $id)
            ->firstOrFail();

        $notif->update([
            'is_read' => true,
            'read_at' => now(),
        ]);

        return back();
    }

    public function markAllAsRead()
    {
        UserNotification::where('user_id', Auth::id())
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);

        return back();
    }

    public function destroy($id)
    {
        $notif = UserNotification::where('user_id', Auth::id())
            ->where('id', $id)
            ->firstOrFail();

        $notif->delete();

        return back();
    }
}

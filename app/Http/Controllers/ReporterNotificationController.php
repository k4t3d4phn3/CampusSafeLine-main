<?php

namespace App\Http\Controllers;

use App\Models\UserNotification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class ReporterNotificationController extends Controller
{
    public function index()
    {
        $reporterId = Auth::id();

        // Fetch notifications for this reporter only
        $user_notifications = UserNotification::where('user_id', $reporterId)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('reporter.notifications', compact('user_notifications'));
    }

    public function markAsRead(UserNotification $user_notification)
    {
        if ($user_notification->user_id !== Auth::id()) {
            abort(403);
        }

        $user_notification->update(['is_read' => true]);

        return redirect()->back();
    }

    public function markAllAsRead()
    {
        UserNotification::where('user_id', Auth::id())
            ->where('is_read', false) 
            ->update(['is_read' => true]);

        return redirect()->back()->with('success', 'All notifications marked as read.');
    }

    public function destroy(UserNotification $user_notification)
    {
        if ($user_notification->user_id !== Auth::id()) {
            abort(403);
        }

        $user_notification->delete();

        return redirect()->back();
    }
}

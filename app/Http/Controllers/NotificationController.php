<?php

namespace App\Http\Controllers;

use App\Models\UserNotification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        return view('notifications.index', [
            'notifications' => $request->user()->userNotifications()->latest()->paginate(20),
        ]);
    }

    /** Mark one as read, then jump to the related appointment (if any). */
    public function read(Request $request, UserNotification $notification)
    {
        abort_unless($notification->user_id === $request->user()->id, 403);

        $notification->update(['is_read' => true]);

        return $notification->url
            ? redirect($notification->url)
            : redirect()->route('notifications.index');
    }

    public function readAll(Request $request)
    {
        $request->user()->userNotifications()->unread()->update(['is_read' => true]);

        return back()->with('success', 'All notifications marked as read.');
    }
}

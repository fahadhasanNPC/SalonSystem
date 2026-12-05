<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $active = [Appointment::PENDING, Appointment::CONFIRMED];

        $upcoming = $user->appointments()
            ->with(['salon', 'service'])
            ->whereIn('status', $active)
            ->whereDate('date', '>=', today())
            ->orderBy('date')
            ->orderBy('time')
            ->get();

        $history = $user->appointments()
            ->with(['salon', 'service'])
            ->where(function ($q) use ($active) {
                $q->whereNotIn('status', $active)->orWhereDate('date', '<', today());
            })
            ->orderByDesc('date')
            ->orderByDesc('time')
            ->paginate(8);

        $notifications = $user->userNotifications()->unread()->latest()->limit(5)->get();

        return view('customer.dashboard', compact('upcoming', 'history', 'notifications'));
    }
}

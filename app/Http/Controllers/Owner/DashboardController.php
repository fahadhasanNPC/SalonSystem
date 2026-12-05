<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $salon = $user->salon ?? abort(404, 'Salon not found.');

        $withRelations = ['customer', 'service'];

        $pending = $salon->appointments()->with($withRelations)
            ->where('status', Appointment::PENDING)
            ->orderBy('date')->orderBy('time')->get();

        $confirmed = $salon->appointments()->with($withRelations)
            ->where('status', Appointment::CONFIRMED)
            ->orderBy('date')->orderBy('time')->get();

        $completed = $salon->appointments()->with('service')
            ->where('status', Appointment::COMPLETED)
            ->get();

        // Earnings per month, newest first. Uses the discounted price when the deposit was paid.
        $earningsByMonth = $completed
            ->groupBy(fn (Appointment $a) => $a->date->format('Y-m'))
            ->map(fn ($group) => $group->sum(fn (Appointment $a) => $a->final_price))
            ->sortKeysDesc();

        $thisMonth = $earningsByMonth[now()->format('Y-m')] ?? 0;

        $todayCount = $confirmed->filter(fn (Appointment $a) => $a->date->isToday())->count();

        $notifications = $user->userNotifications()->unread()->latest()->limit(5)->get();

        return view('owner.dashboard', compact(
            'salon',
            'pending',
            'confirmed',
            'earningsByMonth',
            'thisMonth',
            'todayCount',
            'notifications'
        ) + ['completedCount' => $completed->count()]);
    }
}

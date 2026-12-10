<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        if ($user->isStaff()) {
            return $this->staffDashboard($user);
        }

        return $this->pesertaDashboard($user);
    }

    private function staffDashboard(User $user): View
    {
        $eventsQuery = Event::forStaff($user);

        $totalEvents = (clone $eventsQuery)->count();
        $publishedEvents = (clone $eventsQuery)->where('status', 'published')->count();

        $eventIds = (clone $eventsQuery)->pluck('id');

        $totalRegistrations = Registration::whereIn('event_id', $eventIds)
            ->where('status', 'confirmed')
            ->count();

        $totalAttended = DB::table('attendances')
            ->join('registrations', 'registrations.id', '=', 'attendances.registration_id')
            ->whereIn('registrations.event_id', $eventIds)
            ->count();

        $totalCertificates = Certificate::whereIn('registration_id', function ($query) use ($eventIds) {
            $query->select('id')->from('registrations')->whereIn('event_id', $eventIds);
        })->count();

        $totalPeserta = User::where('role', 'peserta')->count();

        // Statistik per acara (maks 6 terbaru)
        $eventStats = (clone $eventsQuery)
            ->withCount(['registrations' => fn ($q) => $q->where('status', 'confirmed')])
            ->orderByDesc('start_at')
            ->limit(6)
            ->get()
            ->map(fn (Event $event) => [
                'event' => $event,
                'count' => $event->registrations_count,
                'attended' => $event->registrations()->whereHas('attendance')->count(),
            ]);

        $maxCount = max(1, $eventStats->max('count'));

        $recentEvents = (clone $eventsQuery)
            ->withCount(['registrations' => fn ($q) => $q->where('status', 'confirmed')])
            ->latest('created_at')
            ->limit(5)
            ->get();

        $attendanceRate = $totalRegistrations > 0
            ? round($totalAttended / $totalRegistrations * 100)
            : 0;

        return view('dashboard', [
            'mode' => 'staff',
            'stats' => [
                'totalEvents' => $totalEvents,
                'publishedEvents' => $publishedEvents,
                'totalRegistrations' => $totalRegistrations,
                'totalAttended' => $totalAttended,
                'totalCertificates' => $totalCertificates,
                'totalPeserta' => $totalPeserta,
                'attendanceRate' => $attendanceRate,
            ],
            'eventStats' => $eventStats,
            'maxCount' => $maxCount,
            'recentEvents' => $recentEvents,
        ]);
    }

    private function pesertaDashboard(User $user): View
    {
        $registrations = $user->registrations()
            ->with(['event', 'attendance', 'certificate'])
            ->get();

        $active = $registrations->filter(fn (Registration $r) => $r->isConfirmed());
        $attended = $active->filter(fn (Registration $r) => $r->attendance !== null);
        $certificates = $registrations->filter(fn (Registration $r) => $r->certificate !== null);

        $upcoming = $active
            ->filter(fn (Registration $r) => $r->event->end_at->isFuture())
            ->sortBy('event.start_at')
            ->values();

        $nextEvent = $upcoming->first();

        return view('dashboard', [
            'mode' => 'peserta',
            'stats' => [
                'totalRegistrations' => $active->count(),
                'totalAttended' => $attended->count(),
                'totalCertificates' => $certificates->count(),
            ],
            'upcoming' => $upcoming,
            'nextEvent' => $nextEvent,
        ]);
    }
}

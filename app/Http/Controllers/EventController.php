<?php

namespace App\Http\Controllers;

use App\Enums\EventStatus;
use App\Enums\EventType;
use App\Enums\RegistrationStatus;
use App\Exceptions\CertificateException;
use App\Models\Certificate;
use App\Models\Event;
use App\Models\Registration;
use App\Services\CertificateService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(Request $request): View
    {
        $events = Event::query()
            ->published()
            ->when($request->filled('type') && $request->type !== 'all', function ($query, string $type) {
                $query->where('type', $type);
            })
            ->when($request->filled('q'), function ($query, string $keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('title', 'like', "%{$keyword}%")
                        ->orWhere('description', 'like', "%{$keyword}%");
                });
            })
            ->orderByRaw('end_at >= ? DESC', [now()->toDateTimeString()])
            ->orderBy('start_at')
            ->paginate(9)
            ->withQueryString();

        $stats = [
            'events' => Event::query()->published()->count(),
            'participants' => Registration::query()->where('status', RegistrationStatus::Confirmed)->count(),
            'certificates' => Certificate::query()->count(),
        ];

        return view('events.index', [
            'events' => $events,
            'types' => EventType::cases(),
            'activeType' => $request->input('type', 'all'),
            'keyword' => $request->input('q'),
            'stats' => $stats,
        ]);
    }

    public function show(Event $event): View
    {
        $user = auth()->user();

        // Acara ditutup tetap bisa dilihat publik (hanya draft yang disembunyikan).
        if ($event->status === EventStatus::Draft) {
            if ($user === null || ! ($user->isAdmin() || $event->created_by === $user->id)) {
                abort(404);
            }
        }

        $event->load('creator');

        $registration = $user
            ? $event->registrations()->where('user_id', $user->id)->with(['attendance', 'certificate'])->first()
            : null;

        // Self-healing: sudah hadir tapi sertifikat belum terbit, terbitkan sekarang.
        if ($registration !== null
            && $registration->attendance !== null
            && $registration->certificate === null
            && $registration->isConfirmed()) {
            try {
                app(CertificateService::class)->issue($registration);
                $registration->load('certificate');
            } catch (CertificateException) {
                // Ditampilkan sebagai "sedang disiapkan".
            }
        }

        return view('events.show', [
            'event' => $event,
            'registration' => $registration,
            'attended' => $registration?->hasAttended() ?? false,
        ]);
    }
}

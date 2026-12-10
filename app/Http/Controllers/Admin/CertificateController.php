<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\CertificateException;
use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Event;
use App\Models\Registration;
use App\Services\CertificateService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CertificateController extends Controller
{
    public function __construct(private readonly CertificateService $certificates) {}

    public function index(Event $event): View
    {
        Gate::authorize('manage', $event);

        $event->load([
            'registrations.user',
            'registrations.attendance',
            'registrations.certificate',
        ]);

        $registrations = $event->registrations
            ->where('status', 'confirmed')
            ->sortBy('user.name')
            ->values();

        return view('admin.certificates.index', [
            'event' => $event,
            'registrations' => $registrations,
            'issuedCount' => $registrations->filter(fn (Registration $r) => $r->certificate !== null)->count(),
            'attendedCount' => $registrations->filter(fn (Registration $r) => $r->attendance !== null)->count(),
        ]);
    }

    public function store(Request $request, Event $event, Registration $registration): RedirectResponse
    {
        Gate::authorize('manage', $event);

        abort_unless($registration->event_id === $event->id, 404);

        try {
            $this->certificates->issue($registration);
        } catch (CertificateException $e) {
            return back()->withErrors(['certificate' => $e->getMessage()]);
        }

        return back()->with('success', 'Sertifikat berhasil diterbitkan.');
    }

    public function storeAll(Event $event): RedirectResponse
    {
        Gate::authorize('manage', $event);

        $result = $this->certificates->issueAll($event);

        if ($result['issued'] === 0) {
            return back()->with('success', 'Tidak ada sertifikat baru yang diterbitkan (semua yang hadir sudah punya, atau belum ada yang hadir).');
        }

        return back()->with('success', "{$result['issued']} sertifikat diterbitkan. {$result['skipped']} dilewati (belum hadir / sudah punya).");
    }

    public function download(Event $event, Certificate $certificate): StreamedResponse
    {
        Gate::authorize('manage', $event);

        abort_unless($certificate->registration->event_id === $event->id, 404);

        $path = $this->certificates->pdfPath($certificate);

        return Storage::disk('local')->download(
            $path,
            'Sertifikat-'.str_replace('/', '-', $certificate->certificate_no).'.pdf'
        );
    }
}

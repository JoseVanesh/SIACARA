<?php

namespace App\Http\Controllers\Peserta;

use App\Exceptions\CertificateException;
use App\Http\Controllers\Controller;
use App\Models\Registration;
use App\Services\CertificateService;
use App\Services\QrCodeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MyEventController extends Controller
{
    public function myEvents(Request $request): View
    {
        $registrations = Registration::query()
            ->where('user_id', $request->user()->id)
            ->with(['event', 'attendance', 'certificate'])
            ->get()
            ->sortByDesc(fn (Registration $r) => $r->event->start_at);

        // Self-healing: yang sudah hadir tapi sertifikatnya belum terbit, terbitkan sekarang.
        foreach ($registrations as $registration) {
            if ($registration->isConfirmed()
                && $registration->attendance !== null
                && $registration->certificate === null) {
                try {
                    app(CertificateService::class)->issue($registration);
                    $registration->load('certificate');
                } catch (CertificateException) {
                    // Biarkan; dicoba lagi pada kunjungan berikutnya.
                }
            }
        }

        $grouped = $registrations->groupBy(fn (Registration $r) => $r->isConfirmed() ? 'aktif' : 'batal');

        return view('peserta.my-events', [
            'active' => $grouped->get('aktif', collect()),
            'cancelled' => $grouped->get('batal', collect()),
        ]);
    }

    public function qr(Request $request, Registration $registration, QrCodeService $qr): View|RedirectResponse
    {
        abort_unless($registration->user_id === $request->user()->id, 403);
        abort_unless($registration->isConfirmed(), 404);

        $registration->load(['event', 'certificate']);

        // Sudah presensi: QR tidak diperlukan lagi, langsung unduh sertifikat.
        if ($registration->hasAttended()) {
            if ($registration->certificate !== null) {
                return redirect()->route('peserta.certificate.download', $registration->certificate);
            }

            return redirect()->route('peserta.my-events');
        }

        return view('peserta.qr', [
            'registration' => $registration,
            'qrDataUri' => $qr->dataUri($registration->code),
        ]);
    }
}

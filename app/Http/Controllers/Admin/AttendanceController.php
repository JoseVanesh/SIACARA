<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\CertificateException;
use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Event;
use App\Models\Registration;
use App\Services\CertificateService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AttendanceController extends Controller
{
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

        return view('admin.attendances.index', [
            'event' => $event,
            'registrations' => $registrations,
            'attendedCount' => $registrations->filter(fn (Registration $r) => $r->attendance !== null)->count(),
        ]);
    }

    public function checkIn(Request $request, Event $event): JsonResponse
    {
        Gate::authorize('manage', $event);

        $request->validate([
            'code' => ['required', 'string', 'max:20'],
        ]);

        $code = strtoupper(trim($request->input('code')));

        $registration = Registration::query()
            ->where('event_id', $event->id)
            ->where('code', $code)
            ->first();

        if ($registration === null) {
            return response()->json([
                'success' => false,
                'message' => 'Kode "'.$code.'" tidak ditemukan pada acara ini.',
            ], 404);
        }

        if (! $registration->isConfirmed()) {
            return response()->json([
                'success' => false,
                'message' => 'Pendaftaran '.$registration->user->name.' sudah dibatalkan.',
            ], 422);
        }

        if ($registration->attendance !== null) {
            return response()->json([
                'success' => false,
                'message' => $registration->user->name.' sudah presensi pukul '.$registration->attendance->checked_in_at->format('H:i').'.',
            ], 409);
        }

        $attendance = Attendance::create([
            'registration_id' => $registration->id,
            'checked_in_at' => now(),
            'checked_by' => $request->user()->id,
        ]);

        $registration->setRelation('attendance', $attendance);

        $message = 'Presensi berhasil: '.$registration->user->name;
        $certificateNo = null;

        try {
            $certificate = app(CertificateService::class)->issue($registration);
            $certificateNo = $certificate->certificate_no;
            $message .= '. Sertifikat siap diunduh oleh peserta.';
        } catch (CertificateException) {
            $message .= '. Sertifikat dapat diterbitkan dari halaman sertifikat.';
        }

        return response()->json([
            'success' => true,
            'message' => $message,
            'name' => $registration->user->name,
            'code' => $registration->code,
            'time' => $attendance->checked_in_at->format('H:i'),
            'certificate_no' => $certificateNo,
        ]);
    }

    public function destroy(Request $request, Event $event, Attendance $attendance): RedirectResponse
    {
        Gate::authorize('manage', $event);

        abort_unless($attendance->registration->event_id === $event->id, 404);

        $certificate = $attendance->registration->certificate;

        if ($certificate !== null) {
            if ($certificate->pdf_path) {
                Storage::disk('local')->delete($certificate->pdf_path);
            }

            $certificate->delete();
        }

        $attendance->delete();

        return back()->with(
            'success',
            $certificate !== null
                ? 'Data presensi dibatalkan. Sertifikat terkait ikut dicabut.'
                : 'Data presensi dibatalkan.'
        );
    }
}

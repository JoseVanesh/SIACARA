<?php

namespace App\Services;

use App\Exceptions\CertificateException;
use App\Models\Certificate;
use App\Models\Event;
use App\Models\Registration;
use App\Notifications\CertificateReady;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CertificateService
{
    /**
     * Terbitkan sertifikat untuk satu registrasi (harus sudah hadir).
     */
    public function issue(Registration $registration): Certificate
    {
        if (! $registration->hasAttended()) {
            throw new CertificateException('Peserta belum melakukan presensi.');
        }

        if ($registration->certificate !== null) {
            return $registration->certificate;
        }

        $registration->loadMissing(['event', 'user']);

        $certificate = DB::transaction(function () use ($registration) {
            $certificateNo = $this->nextNumber();

            $certificate = Certificate::create([
                'registration_id' => $registration->id,
                'certificate_no' => $certificateNo,
                'issued_at' => now(),
            ]);

            $pdf = Pdf::loadView('certificates.pdf', [
                'certificate' => $certificate,
                'registration' => $registration,
                'event' => $registration->event,
                'participant' => $registration->user,
                'qrDataUri' => app(QrCodeService::class)->dataUri($certificateNo),
            ])->setPaper('a4', 'landscape');

            $path = 'certificates/'.str_replace('/', '-', $certificateNo).'.pdf';
            Storage::disk('local')->put($path, $pdf->output());

            $certificate->update(['pdf_path' => $path]);

            return $certificate;
        });

        if (filled($registration->user->email)) {
            $registration->user->notify(new CertificateReady($certificate));
        }

        return $certificate;
    }

    /**
     * Terbitkan sertifikat massal untuk semua peserta hadir yang belum punya.
     *
     * @return array{issued: int, skipped: int}
     */
    public function issueAll(Event $event): array
    {
        $issued = 0;
        $skipped = 0;

        $registrations = $event->registrations()
            ->where('status', 'confirmed')
            ->with(['attendance', 'user', 'event'])
            ->get();

        foreach ($registrations as $registration) {
            if ($registration->attendance === null) {
                $skipped++;

                continue;
            }

            if ($registration->certificate !== null) {
                $skipped++;

                continue;
            }

            $this->issue($registration);
            $issued++;
        }

        return ['issued' => $issued, 'skipped' => $skipped];
    }

    public function pdfPath(Certificate $certificate): string
    {
        if ($certificate->pdf_path && Storage::disk('local')->exists($certificate->pdf_path)) {
            return $certificate->pdf_path;
        }

        // Regenerate bila file hilang
        $registration = $certificate->registration()->with(['event', 'user'])->first();

        $pdf = Pdf::loadView('certificates.pdf', [
            'certificate' => $certificate,
            'registration' => $registration,
            'event' => $registration->event,
            'participant' => $registration->user,
            'qrDataUri' => app(QrCodeService::class)->dataUri($certificate->certificate_no),
        ])->setPaper('a4', 'landscape');

        $path = $certificate->pdf_path ?: 'certificates/'.str_replace('/', '-', $certificate->certificate_no).'.pdf';
        Storage::disk('local')->put($path, $pdf->output());
        $certificate->update(['pdf_path' => $path]);

        return $path;
    }

    private function nextNumber(): string
    {
        $year = now()->year;
        $prefix = sprintf('CERT-%d-', $year);

        $attempts = 0;

        do {
            $lastSequence = Certificate::query()
                ->where('certificate_no', 'like', $prefix.'%')
                ->lockForUpdate()
                ->count();

            $number = $prefix.str_pad((string) ($lastSequence + 1), 4, '0', STR_PAD_LEFT);
            $attempts++;

            try {
                if (! Certificate::where('certificate_no', $number)->exists()) {
                    return $number;
                }
            } catch (QueryException) {
                usleep(50_000);
            }
        } while ($attempts < 10);

        throw new CertificateException('Gagal membuat nomor sertifikat unik.');
    }
}

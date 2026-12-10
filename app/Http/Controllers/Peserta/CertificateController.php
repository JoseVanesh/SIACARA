<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Services\CertificateService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CertificateController extends Controller
{
    public function __construct(private readonly CertificateService $certificates) {}

    public function download(Request $request, Certificate $certificate): StreamedResponse
    {
        $registration = $certificate->registration;

        abort_unless(
            $registration->user_id === $request->user()->id
            || $request->user()->isAdmin(),
            403
        );

        $path = $this->certificates->pdfPath($certificate);

        return Storage::disk('local')->download(
            $path,
            'Sertifikat-'.str_replace('/', '-', $certificate->certificate_no).'.pdf'
        );
    }
}

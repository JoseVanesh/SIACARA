<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CertificateVerificationController extends Controller
{
    public function __invoke(Request $request, string $certificateNo): View
    {
        $certificate = Certificate::query()
            ->where('certificate_no', $certificateNo)
            ->with(['registration.event', 'registration.user'])
            ->first();

        return view('certificates.verify', [
            'certificate' => $certificate,
            'certificateNo' => $certificateNo,
        ]);
    }
}

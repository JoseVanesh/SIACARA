<?php

namespace App\Http\Controllers;

use App\Exceptions\RegistrationException;
use App\Models\Event;
use App\Models\Registration;
use App\Services\RegistrationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    public function __construct(private readonly RegistrationService $registrations) {}

    public function store(Request $request, Event $event): RedirectResponse
    {
        try {
            $this->registrations->register($request->user(), $event);
        } catch (RegistrationException $e) {
            return back()->withErrors(['registration' => $e->getMessage()]);
        }

        return back()->with('success', 'Pendaftaran berhasil! Lihat kode registrasi dan QR presensi di halaman Acara Saya.');
    }

    public function cancel(Request $request, Registration $registration): RedirectResponse
    {
        abort_unless($registration->user_id === $request->user()->id, 403);

        try {
            $this->registrations->cancel($registration);
        } catch (RegistrationException $e) {
            return back()->withErrors(['registration' => $e->getMessage()]);
        }

        return back()->with('success', 'Pendaftaran berhasil dibatalkan.');
    }
}

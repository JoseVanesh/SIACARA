<?php

namespace App\Services;

use App\Enums\EventStatus;
use App\Enums\RegistrationStatus;
use App\Exceptions\RegistrationException;
use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use App\Notifications\RegistrationConfirmed;
use Illuminate\Support\Facades\DB;

class RegistrationService
{
    public function register(User $user, Event $event): Registration
    {
        if (! $user->isPeserta()) {
            throw new RegistrationException('Hanya akun peserta yang dapat mendaftar acara. Akun panitia/admin mengelola acara.');
        }

        if ($event->status !== EventStatus::Published) {
            throw new RegistrationException('Pendaftaran untuk acara ini belum dibuka.');
        }

        if ($event->registration_deadline !== null && now()->greaterThan($event->registration_deadline)) {
            throw new RegistrationException('Batas pendaftaran acara ini sudah lewat.');
        }

        $existing = Registration::query()
            ->where('event_id', $event->id)
            ->where('user_id', $user->id)
            ->first();

        if ($existing?->isConfirmed()) {
            throw new RegistrationException('Anda sudah terdaftar pada acara ini.');
        }

        $registration = DB::transaction(function () use ($user, $event, $existing) {
            $confirmedCount = Registration::query()
                ->where('event_id', $event->id)
                ->where('status', RegistrationStatus::Confirmed)
                ->lockForUpdate()
                ->count();

            if ($event->quota !== null && $confirmedCount >= $event->quota) {
                throw new RegistrationException('Kuota peserta acara ini sudah penuh.');
            }

            if ($existing !== null) {
                $existing->update([
                    'status' => RegistrationStatus::Confirmed,
                    'code' => Registration::generateCode(),
                    'registered_at' => now(),
                    'cancelled_at' => null,
                ]);

                return $existing->refresh();
            }

            return Registration::create([
                'event_id' => $event->id,
                'user_id' => $user->id,
                'status' => RegistrationStatus::Confirmed,
                'registered_at' => now(),
            ]);
        });

        $registration->load(['event', 'user']);

        if (filled($registration->user->email)) {
            $registration->user->notify(new RegistrationConfirmed($registration));
        }

        return $registration;
    }

    public function cancel(Registration $registration): void
    {
        if (! $registration->isConfirmed()) {
            throw new RegistrationException('Registrasi ini sudah dibatalkan.');
        }

        if ($registration->event->start_at->isPast()) {
            throw new RegistrationException('Pembatalan tidak bisa dilakukan karena acara sudah dimulai.');
        }

        $registration->update([
            'status' => RegistrationStatus::Cancelled,
            'cancelled_at' => now(),
        ]);
    }
}

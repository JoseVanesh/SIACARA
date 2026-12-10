<?php

namespace App\Notifications;

use App\Models\Certificate;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CertificateReady extends Notification
{
    use Queueable;

    public function __construct(private readonly Certificate $certificate) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $registration = $this->certificate->registration;
        $event = $registration->event;

        return (new MailMessage)
            ->subject('E-Sertifikat Siap: '.$event->title)
            ->greeting('Halo '.$notifiable->name.'!')
            ->line('Selamat! E-sertifikat untuk acara **'.$event->title.'** sudah dapat diunduh.')
            ->line('Nomor sertifikat: `'.$this->certificate->certificate_no.'`')
            ->action('Unduh Sertifikat', route('peserta.certificate.download', $this->certificate))
            ->line('Simpan nomor sertifikat untuk verifikasi keaslian.');
    }
}

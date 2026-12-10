<?php

namespace App\Notifications;

use App\Models\Registration;
use App\Services\QrCodeService;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RegistrationConfirmed extends Notification
{
    use Queueable;

    public function __construct(private readonly Registration $registration) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $event = $this->registration->event;
        $qr = app(QrCodeService::class);

        $mail = (new MailMessage)
            ->subject('Pendaftaran Berhasil: '.$event->title)
            ->greeting('Halo '.$notifiable->name.'!')
            ->line('Pendaftaran Anda pada acara berikut berhasil dikonfirmasi:')
            ->line('**'.$event->title.'**')
            ->line('Tanggal: '.$event->start_at->translatedFormat('d F Y, H:i').' WIB')
            ->line($event->type->value === 'webinar'
                ? 'Jenis: Webinar (link dikirim/ditampilkan saat acara)'
                : 'Lokasi: '.($event->location ?? '-'))
            ->line('Kode registrasi: `'.$this->registration->code.'`')
            ->line('Gunakan QR code terlampir untuk presensi saat hari acara.')
            ->action('Lihat Acara Saya', url('/acara-saya'))
            ->line('Terima kasih telah mendaftar.');

        $mail->attachData(
            $qr->png($this->registration->code),
            'qr-presensi-'.$this->registration->code.'.png',
            ['mime' => 'image/png'],
        );

        return $mail;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'registration_id' => $this->registration->id,
        ];
    }
}

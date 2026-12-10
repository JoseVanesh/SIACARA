<?php

namespace App\Notifications;

use App\Models\Registration;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class EventReminder extends Notification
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

        $mail = (new MailMessage)
            ->subject('Pengingat: '.$event->title.' besok')
            ->greeting('Halo '.$notifiable->name.'!')
            ->line('Ini pengingat bahwa acara **'.$event->title.'** akan berlangsung **besok**.')
            ->line('Tanggal: '.$event->start_at->translatedFormat('d F Y, H:i').' WIB')
            ->line($event->type->value === 'webinar'
                ? 'Jenis: Webinar (link tersedia di halaman acara setelah login).'
                : 'Lokasi: '.($event->location ?? '-'))
            ->line('Jangan lupa menunjukkan QR presensi Anda kepada panitia.')
            ->action('Lihat Acara Saya', url('/acara-saya'));

        if ($event->type->value === 'webinar' && $event->meeting_link) {
            $mail->line('Link webinar: '.$event->meeting_link);
        }

        return $mail->line('Sampai jumpa!');
    }
}

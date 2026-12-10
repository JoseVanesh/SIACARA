<?php

namespace App\Console\Commands;

use App\Models\Event;
use App\Notifications\EventReminder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class SendEventReminders extends Command
{
    protected $signature = 'reminders:send';

    protected $description = 'Kirim email pengingat H-1 kepada peserta yang terdaftar';

    public function handle(): int
    {
        $tomorrow = now()->addDay()->toDateString();

        $events = Event::query()
            ->whereDate('start_at', $tomorrow)
            ->where('status', 'published')
            ->get();

        $sent = 0;

        foreach ($events as $event) {
            $registrations = $event->registrations()
                ->where('status', 'confirmed')
                ->whereHas('user', fn ($query) => $query->whereNotNull('email'))
                ->with('user')
                ->get();

            foreach ($registrations as $registration) {
                $key = sprintf(
                    'event-reminder:%d:%d:%s',
                    $event->id,
                    $registration->user_id,
                    $tomorrow,
                );

                // Cache::add hanya berhasil sekali → anti kirim dobel
                if (! Cache::add($key, true, now()->addDays(2))) {
                    continue;
                }

                $registration->user->notify(new EventReminder($registration));
                $sent++;
            }
        }

        $this->info("{$sent} pengingat dikirim untuk ".count($events).' acara besok.');

        return self::SUCCESS;
    }
}

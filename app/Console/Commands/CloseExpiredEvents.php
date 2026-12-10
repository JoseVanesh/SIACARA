<?php

namespace App\Console\Commands;

use App\Enums\EventStatus;
use App\Models\Event;
use Illuminate\Console\Command;

class CloseExpiredEvents extends Command
{
    protected $signature = 'events:close-expired';

    protected $description = 'Tutup acara yang pendaftarannya sudah lewat deadline atau sudah selesai';

    public function handle(): int
    {
        $count = Event::query()
            ->where('status', EventStatus::Published)
            ->where(function ($query) {
                $query->where(function ($q) {
                    $q->whereNotNull('registration_deadline')
                        ->where('registration_deadline', '<', now());
                })->orWhere('end_at', '<', now());
            })
            ->update(['status' => EventStatus::Closed->value]);

        $this->info("{$count} acara ditutup otomatis.");

        return self::SUCCESS;
    }
}

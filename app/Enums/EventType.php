<?php

namespace App\Enums;

enum EventType: string
{
    case Seminar = 'seminar';
    case Webinar = 'webinar';

    public function label(): string
    {
        return match ($this) {
            self::Seminar => 'Seminar',
            self::Webinar => 'Webinar',
        };
    }
}

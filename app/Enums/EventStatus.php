<?php

namespace App\Enums;

enum EventStatus: string
{
    case Draft = 'draft';
    case Published = 'published';
    case Closed = 'closed';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::Published => 'Dibuka',
            self::Closed => 'Ditutup',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Draft => 'badge badge--neutral',
            self::Published => 'badge badge--success',
            self::Closed => 'badge badge--danger',
        };
    }
}

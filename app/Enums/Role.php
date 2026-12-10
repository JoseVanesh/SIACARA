<?php

namespace App\Enums;

enum Role: string
{
    case Admin = 'admin';
    case Panitia = 'panitia';
    case Peserta = 'peserta';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Admin',
            self::Panitia => 'Panitia',
            self::Peserta => 'Peserta',
        };
    }
}

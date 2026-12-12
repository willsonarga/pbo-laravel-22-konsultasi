<?php

namespace App\Domain;

final class BookingCodeGenerator
{
    public static function generate(): string
    {
        return date('Ymd')
            . '-'
            . strtoupper(bin2hex(random_bytes(4)));
    }
}

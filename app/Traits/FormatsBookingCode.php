<?php

namespace App\Traits;

trait FormatsBookingCode
{
    public function formatBookingCode(string $code): string
    {
        return 'KNS-' . strtoupper(trim($code));
    }
}

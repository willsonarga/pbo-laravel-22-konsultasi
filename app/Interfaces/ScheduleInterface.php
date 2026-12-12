<?php

namespace App\Interfaces;

interface ScheduleInterface
{
    public function checkAvailability(
        int $scheduleId
    ): bool;
}

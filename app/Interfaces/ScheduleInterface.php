<?php

namespace App\Interfaces;

interface ScheduleInterface
{
    public function checkAvailability(
        int $scheduleId
    ): bool;

    public function hasTimeConflict(
        int $doctorId,
        string $date,
        string $startTime,
        string $endTime,
        ?int $excludeScheduleId = null
    ): bool;
}

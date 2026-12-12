<?php

namespace App\Services;

use App\Interfaces\ScheduleInterface;
use App\Models\Schedule;

class ScheduleService implements ScheduleInterface
{
    public function checkAvailability(int $scheduleId): bool
    {
        return Schedule::query()
            ->whereKey($scheduleId)
            ->where('is_available', true)
            ->where(function ($query) {
                $query->whereDate(
                    'schedule_date',
                    '>',
                    now()->toDateString()
                )->orWhere(function ($query) {
                    $query->whereDate(
                        'schedule_date',
                        now()->toDateString()
                    )->where(
                        'start_time',
                        '>',
                        now()->format('H:i:s')
                    );
                });
            })
            ->whereDoesntHave('appointments', function ($query) {
                $query->whereIn('status', [
                    'pending',
                    'confirmed'
                ]);
            })
            ->exists();
    }
}

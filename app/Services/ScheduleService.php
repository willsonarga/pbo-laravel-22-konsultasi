<?php

namespace App\Services;

use App\Interfaces\ScheduleInterface;
use App\Models\Schedule;

class ScheduleService implements ScheduleInterface
{
    // Memeriksa apakah jadwal tersedia untuk booking
    public function checkAvailability(int $scheduleId): bool
    {
        return Schedule::query()
            ->whereKey($scheduleId)
            ->where('is_available', true)

            // Dokter dan spesialisasi harus aktif
            ->whereHas('doctor', function ($query) {
                $query->where('is_active', true)
                    ->whereHas('specialty', function ($specialty) {
                        $specialty->where('is_active', true);
                    });
            })

            // Jadwal belum berlalu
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

            // Tidak boleh memiliki reservasi aktif
            ->whereDoesntHave('appointments', function ($query) {
                $query->whereIn('status', [
                    'pending',
                    'confirmed',
                ]);
            })

            ->exists();
    }

    // Memeriksa apakah dua jadwal saling bertabrakan
    public function hasTimeConflict(
        int $doctorId,
        string $date,
        string $startTime,
        string $endTime,
        ?int $excludeScheduleId = null
    ): bool {

        return Schedule::query()
            ->where('doctor_id', $doctorId)
            ->whereDate('schedule_date', $date)

            ->when(
                $excludeScheduleId !== null,
                function ($query) use ($excludeScheduleId) {
                    $query->where('id', '<>', $excludeScheduleId);
                }
            )

            ->where('start_time', '<', $endTime)
            ->where('end_time', '>', $startTime)
            ->exists();
    }
}

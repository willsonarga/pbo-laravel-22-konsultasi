<?php

namespace App\Domain;

use InvalidArgumentException;

class AppointmentData
{
    private int $patientId;
    private int $scheduleId;
    private ?string $complaint;

    public function __construct(
        int $patientId,
        int $scheduleId,
        ?string $complaint = null
    ) {
        if ($patientId <= 0 || $scheduleId <= 0) {
            throw new InvalidArgumentException(
                'ID pasien dan jadwal harus valid.'
            );
        }

        $this->patientId = $patientId;
        $this->scheduleId = $scheduleId;

        $complaint = trim($complaint ?? '');

        $this->complaint = $complaint !== ''
            ? $complaint
            : null;
    }

    public function getPatientId(): int
    {
        return $this->patientId;
    }

    public function getScheduleId(): int
    {
        return $this->scheduleId;
    }

    public function getComplaint(): ?string
    {
        return $this->complaint;
    }
}

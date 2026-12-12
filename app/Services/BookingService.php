<?php

namespace App\Services;

use App\Domain\AppointmentData;
use App\Domain\BookingCodeGenerator;
use App\Exceptions\ScheduleAlreadyBookedException;
use App\Interfaces\ScheduleInterface;
use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Schedule;
use App\Traits\FormatsBookingCode;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class BookingService
{
    use FormatsBookingCode;

    private ScheduleInterface $scheduleService;

    // Constructor dengan dependency injection
    public function __construct(
        ScheduleInterface $scheduleService
    ) {
        $this->scheduleService = $scheduleService;
    }

    public function book(AppointmentData $data): Appointment
    {
        return DB::transaction(function () use ($data) {

            // Memastikan profil pasien tersedia
            $patientExists = Patient::query()
                ->whereKey($data->getPatientId())
                ->exists();

            if (!$patientExists) {
                throw new InvalidArgumentException(
                    'Profil pasien tidak ditemukan.'
                );
            }

            // Mengunci jadwal selama proses booking
            $schedule = Schedule::query()
                ->whereKey($data->getScheduleId())
                ->lockForUpdate()
                ->first();

            if (
                !$schedule ||
                !$schedule->is_available ||
                !$this->scheduleService->checkAvailability(
                    $data->getScheduleId()
                )
            ) {
                throw new ScheduleAlreadyBookedException(
                    'Jadwal dokter sudah tidak tersedia.'
                );
            }

            // Membuat kode booking
            $bookingCode = $this->formatBookingCode(
                BookingCodeGenerator::generate()
            );

            // Menyimpan reservasi
            $appointment = Appointment::create([
                'patient_id' => $data->getPatientId(),
                'schedule_id' => $schedule->id,
                'booking_code' => $bookingCode,
                'status' => 'pending',
                'complaint' => $data->getComplaint(),
            ]);

            // Menandai jadwal sebagai tidak tersedia
            $schedule->update([
                'is_available' => false
            ]);

            return $appointment;

        }, 3);
    }
}

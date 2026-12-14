<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Schedule;
use App\Models\Specialty;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PatientBookingTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Membuat akun dan profil pasien untuk pengujian.
     */
    private function createPatient(string $email): array
    {
        $user = User::factory()->create([
            'name' => 'Pasien Pengujian',
            'email' => $email,
            'role' => 'patient',
        ]);

        $patient = Patient::create([
            'user_id' => $user->id,
        ]);

        return [$user, $patient];
    }

    /**
     * Membuat jadwal dokter yang tersedia.
     */
    private function createAvailableSchedule(): Schedule
    {
        $doctorUser = User::factory()->create([
            'name' => 'Dokter Pengujian',
            'role' => 'doctor',
        ]);

        $specialty = Specialty::create([
            'name' => 'Dokter Umum',
            'description' => 'Spesialisasi untuk pengujian.',
            'is_active' => true,
        ]);

        $doctor = Doctor::create([
            'user_id' => $doctorUser->id,
            'specialty_id' => $specialty->id,
            'license_number' => 'STR-TEST-001',
            'phone' => '081234567890',
            'bio' => 'Profil dokter untuk pengujian.',
            'consultation_fee' => 75000,
            'is_active' => true,
        ]);

        return Schedule::create([
            'doctor_id' => $doctor->id,
            'schedule_date' => now()->addDays(2)->toDateString(),
            'start_time' => '09:00:00',
            'end_time' => '10:00:00',
            'consultation_type' => 'online',
            'is_available' => true,
            'notes' => 'Jadwal pengujian otomatis.',
        ]);
    }

    public function test_patient_can_book_available_schedule(): void
    {
        [$user, $patient] = $this->createPatient(
            'pasien1@example.com'
        );

        $schedule = $this->createAvailableSchedule();

        $response = $this->actingAs($user)->post(
            route('patient.schedules.store', $schedule),
            [
                'complaint' => 'Pengujian booking konsultasi.',
            ]
        );

        $response->assertRedirect(
            route('patient.appointments.index')
        );

        $response->assertSessionHas('success');

        $this->assertDatabaseHas('appointments', [
            'patient_id' => $patient->id,
            'schedule_id' => $schedule->id,
            'status' => 'pending',
            'complaint' => 'Pengujian booking konsultasi.',
        ]);

        $appointment = Appointment::where(
            'patient_id',
            $patient->id
        )->firstOrFail();

        $this->assertNotEmpty($appointment->booking_code);

        $this->assertFalse(
            $schedule->fresh()->is_available
        );
    }

    public function test_schedule_cannot_be_booked_twice(): void
    {
        [$firstUser] = $this->createPatient(
            'pasien1@example.com'
        );

        [$secondUser] = $this->createPatient(
            'pasien2@example.com'
        );

        $schedule = $this->createAvailableSchedule();

        // Pasien pertama berhasil melakukan booking.
        $this->actingAs($firstUser)->post(
            route('patient.schedules.store', $schedule),
            [
                'complaint' => 'Booking pertama.',
            ]
        );

        // Pasien kedua mencoba memakai jadwal yang sama.
        $response = $this->actingAs($secondUser)->post(
            route('patient.schedules.store', $schedule),
            [
                'complaint' => 'Booking kedua.',
            ]
        );

        $response->assertSessionHas('error');

        // Hanya satu reservasi yang boleh tercatat.
        $this->assertDatabaseCount('appointments', 1);

        $this->assertFalse(
            $schedule->fresh()->is_available
        );
    }

    public function test_patient_cannot_cancel_another_patients_appointment(): void
    {
        [$firstUser] = $this->createPatient(
            'pasien1@example.com'
        );

        [, $secondPatient] = $this->createPatient(
            'pasien2@example.com'
        );

        $schedule = $this->createAvailableSchedule();

        $appointment = Appointment::create([
            'patient_id' => $secondPatient->id,
            'schedule_id' => $schedule->id,
            'booking_code' => 'TEST-BOOKING-001',
            'status' => 'pending',
            'complaint' => 'Reservasi untuk pengujian.',
        ]);

        // Pasien pertama mencoba membatalkan reservasi pasien kedua.
        $response = $this->actingAs($firstUser)->patch(
            route('patient.appointments.cancel', $appointment),
            [
                'cancellation_reason' => 'Percobaan tidak sah.',
            ]
        );

        $response->assertNotFound();

        // Reservasi milik pasien kedua tidak boleh berubah.
        $this->assertDatabaseHas('appointments', [
            'id' => $appointment->id,
            'status' => 'pending',
        ]);
    }

    public function test_patient_can_cancel_own_pending_appointment(): void
    {
        [$user, $patient] = $this->createPatient(
            'pasien1@example.com'
        );

        $schedule = $this->createAvailableSchedule();

        // Membuat reservasi melalui fitur booking.
        $this->actingAs($user)->post(
            route('patient.schedules.store', $schedule),
            [
                'complaint' => 'Pengujian pembatalan.',
            ]
        );

        $appointment = Appointment::where(
            'patient_id',
            $patient->id
        )->firstOrFail();

        // Memastikan jadwal awalnya sudah tidak tersedia.
        $this->assertFalse(
            $schedule->fresh()->is_available
        );

        // Pasien membatalkan reservasinya sendiri.
        $response = $this->actingAs($user)->patch(
            route('patient.appointments.cancel', $appointment),
            [
                'cancellation_reason' => 'Jadwal berubah.',
            ]
        );

        $response->assertRedirect(
            route('patient.appointments.index')
        );

        $response->assertSessionHas('success');

        $this->assertDatabaseHas('appointments', [
            'id' => $appointment->id,
            'status' => 'cancelled',
            'cancellation_reason' => 'Jadwal berubah.',
        ]);

        // Jadwal masa depan kembali tersedia karena
        // tidak ada reservasi aktif lainnya.
        $this->assertTrue(
            $schedule->fresh()->is_available
        );
    }

    public function test_completed_appointment_cannot_be_cancelled(): void
    {
        [$user, $patient] = $this->createPatient(
            'pasien1@example.com'
        );

        $schedule = $this->createAvailableSchedule();

        $schedule->update([
            'is_available' => false,
        ]);

        $appointment = Appointment::create([
            'patient_id' => $patient->id,
            'schedule_id' => $schedule->id,
            'booking_code' => 'TEST-BOOKING-002',
            'status' => 'completed',
            'complaint' => 'Pengujian reservasi selesai.',
        ]);

        $response = $this->actingAs($user)->patch(
            route('patient.appointments.cancel', $appointment),
            [
                'cancellation_reason' => 'Percobaan pembatalan.',
            ]
        );

        $response->assertRedirect(
            route('patient.appointments.index')
        );

        $response->assertSessionHas('error');

        $this->assertDatabaseHas('appointments', [
            'id' => $appointment->id,
            'status' => 'completed',
        ]);

        $this->assertFalse(
            $schedule->fresh()->is_available
        );
    }
}

<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\ConsultationRecord;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Schedule;
use App\Models\Specialty;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class DoctorConsultationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Membuat akun dokter beserta profil profesionalnya.
     */
    private function createDoctor(
        string $email,
        bool $active = true
    ): array {
        $user = User::factory()->create([
            'name' => 'Dokter Pengujian',
            'email' => $email,
            'role' => 'doctor',
        ]);

        $specialty = Specialty::create([
            'name' => 'Spesialis ' . Str::upper(Str::random(6)),
            'description' => 'Data spesialisasi pengujian.',
            'is_active' => true,
        ]);

        $doctor = Doctor::create([
            'user_id' => $user->id,
            'specialty_id' => $specialty->id,
            'license_number' => 'STR-' . Str::upper(Str::random(10)),
            'phone' => '081234567890',
            'bio' => 'Profil dokter untuk pengujian.',
            'consultation_fee' => 75000,
            'is_active' => $active,
        ]);

        return [$user, $doctor];
    }

    /**
     * Membuat akun pasien beserta profilnya.
     */
    private function createPatient(string $email): Patient
    {
        $user = User::factory()->create([
            'name' => 'Pasien Pengujian',
            'email' => $email,
            'role' => 'patient',
        ]);

        return Patient::create([
            'user_id' => $user->id,
        ]);
    }

    /**
     * Membuat reservasi untuk dokter dan pasien tertentu.
     */
    private function createAppointment(
        Doctor $doctor,
        Patient $patient,
        string $status = 'confirmed'
    ): Appointment {
        $schedule = Schedule::create([
            'doctor_id' => $doctor->id,
            'schedule_date' => now()->addDays(2)->toDateString(),
            'start_time' => '09:00:00',
            'end_time' => '10:00:00',
            'consultation_type' => 'online',
            'is_available' => false,
            'notes' => 'Jadwal pengujian.',
        ]);

        return Appointment::create([
            'patient_id' => $patient->id,
            'schedule_id' => $schedule->id,
            'booking_code' => 'TEST-' . Str::upper(Str::random(10)),
            'status' => $status,
            'complaint' => 'Data simulasi konsultasi.',
        ]);
    }

    public function test_doctor_can_complete_confirmed_appointment(): void
    {
        [$doctorUser, $doctor] = $this->createDoctor(
            'dokter1@example.com'
        );

        $patient = $this->createPatient(
            'pasien1@example.com'
        );

        $appointment = $this->createAppointment(
            $doctor,
            $patient,
            'confirmed'
        );

        $followUpDate = now()->addDays(7)->toDateString();

        $response = $this->actingAs($doctorUser)->post(
            route('doctor.appointments.complete', $appointment),
            [
                'consultation_summary' =>
                'Ringkasan konsultasi untuk pengujian otomatis.',
                'diagnosis' => 'Data diagnosis simulasi.',
                'recommendations' => 'Data rekomendasi simulasi.',
                'follow_up_date' => $followUpDate,
            ]
        );

        $response->assertRedirect(
            route('doctor.appointments.show', $appointment)
        );

        $response->assertSessionHas('success');

        $this->assertDatabaseHas('appointments', [
            'id' => $appointment->id,
            'status' => 'completed',
        ]);

        $this->assertDatabaseHas('consultation_records', [
            'appointment_id' => $appointment->id,
            'consultation_summary' =>
            'Ringkasan konsultasi untuk pengujian otomatis.',
            'diagnosis' => 'Data diagnosis simulasi.',
            'recommendations' => 'Data rekomendasi simulasi.',
        ]);

        // Memastikan tanggal tetap benar setelah dibaca melalui model.
        $record = ConsultationRecord::where(
            'appointment_id',
            $appointment->id
        )->firstOrFail();

        $this->assertSame(
            $followUpDate,
            $record->follow_up_date->toDateString()
        );

        $this->assertDatabaseCount('consultation_records', 1);
    }

    public function test_pending_appointment_cannot_be_completed(): void
    {
        [$doctorUser, $doctor] = $this->createDoctor(
            'dokter1@example.com'
        );

        $patient = $this->createPatient(
            'pasien1@example.com'
        );

        $appointment = $this->createAppointment(
            $doctor,
            $patient,
            'pending'
        );

        $response = $this->actingAs($doctorUser)->post(
            route('doctor.appointments.complete', $appointment),
            [
                'consultation_summary' =>
                'Ringkasan konsultasi pengujian.',
            ]
        );

        $response->assertRedirect();

        $response->assertSessionHas('error');

        $this->assertDatabaseHas('appointments', [
            'id' => $appointment->id,
            'status' => 'pending',
        ]);

        $this->assertDatabaseMissing('consultation_records', [
            'appointment_id' => $appointment->id,
        ]);
    }

    public function test_doctor_cannot_access_another_doctors_appointment(): void
    {
        [$firstDoctorUser] = $this->createDoctor(
            'dokter1@example.com'
        );

        [, $secondDoctor] = $this->createDoctor(
            'dokter2@example.com'
        );

        $patient = $this->createPatient(
            'pasien1@example.com'
        );

        $appointment = $this->createAppointment(
            $secondDoctor,
            $patient
        );

        $response = $this->actingAs($firstDoctorUser)->get(
            route('doctor.appointments.show', $appointment)
        );

        $response->assertNotFound();

        $this->assertDatabaseHas('appointments', [
            'id' => $appointment->id,
            'status' => 'confirmed',
        ]);
    }

    public function test_consultation_record_cannot_be_created_twice(): void
    {
        [$doctorUser, $doctor] = $this->createDoctor(
            'dokter1@example.com'
        );

        $patient = $this->createPatient(
            'pasien1@example.com'
        );

        $appointment = $this->createAppointment(
            $doctor,
            $patient,
            'confirmed'
        );

        // Membuat catatan yang sudah ada.
        // Status tetap confirmed untuk menguji perlindungan
        // khusus terhadap pembuatan catatan duplikat.
        $appointment->consultationRecord()->create([
            'consultation_summary' =>
            'Catatan konsultasi yang sudah tersedia.',
            'diagnosis' => 'Diagnosis simulasi.',
            'recommendations' => 'Rekomendasi simulasi.',
            'follow_up_date' => null,
        ]);

        $response = $this->actingAs($doctorUser)->post(
            route('doctor.appointments.complete', $appointment),
            [
                'consultation_summary' =>
                'Percobaan membuat catatan kedua.',
            ]
        );

        $response->assertRedirect();

        $response->assertSessionHas('error');

        $this->assertDatabaseCount('consultation_records', 1);

        $this->assertDatabaseHas('appointments', [
            'id' => $appointment->id,
            'status' => 'confirmed',
        ]);
    }

    public function test_inactive_doctor_cannot_access_doctor_dashboard(): void
    {
        [$doctorUser] = $this->createDoctor(
            'dokternonaktif@example.com',
            false
        );

        $response = $this->actingAs($doctorUser)->get(
            route('doctor.dashboard')
        );

        $response->assertForbidden();
    }
}

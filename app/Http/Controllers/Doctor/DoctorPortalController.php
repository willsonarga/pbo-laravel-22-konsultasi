<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Appointment;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DoctorPortalController extends Controller
{
    // Memastikan pengguna memiliki profil dokter aktif
    private function getDoctor(Request $request): Doctor
    {
        $doctor = $request->user()->doctor;

        if (!$doctor || !$doctor->is_active) {
            abort(403, 'Profil dokter tidak aktif.');
        }

        return $doctor;
    }

    // Mengambil reservasi khusus dokter yang login
    private function appointmentQuery(Doctor $doctor)
    {
        return Appointment::query()
            ->whereHas('schedule', function ($query) use ($doctor) {
                $query->where('doctor_id', $doctor->id);
            });
    }

    // Dashboard Dokter
    public function dashboard(Request $request): View
    {
        $doctor = $this->getDoctor($request);

        $query = $this->appointmentQuery($doctor);

        return view('dashboard.doctor', [
            'doctor' => $doctor->load([
                'user',
                'specialty',
            ]),
            'totalAppointments' => (clone $query)->count(),
            'pendingAppointments' => (clone $query)
                ->where('status', 'pending')
                ->count(),
            'confirmedAppointments' => (clone $query)
                ->where('status', 'confirmed')
                ->count(),
            'completedAppointments' => (clone $query)
                ->where('status', 'completed')
                ->count(),
        ]);
    }

    // Daftar reservasi milik dokter
    public function appointments(Request $request): View
    {
        $doctor = $this->getDoctor($request);

        $appointments = $this->appointmentQuery($doctor)
            ->with([
                'patient.user',
                'schedule',
                'consultationRecord',
            ])
            ->latest('booked_at')
            ->paginate(10);

        return view(
            'doctor.appointments.index',
            compact('appointments')
        );
    }

    // Detail reservasi
    public function show(
        Request $request,
        Appointment $appointment
    ): View {

        $doctor = $this->getDoctor($request);

        // Memastikan reservasi memang milik dokter ini
        $appointment = $this->appointmentQuery($doctor)
            ->with([
                'patient.user',
                'schedule',
                'consultationRecord',
            ])
            ->whereKey($appointment->id)
            ->firstOrFail();

        return view(
            'doctor.appointments.show',
            compact('appointment')
        );
    }

    // Membuat catatan dan menyelesaikan konsultasi
    public function complete(
        Request $request,
        Appointment $appointment
    ): RedirectResponse {

        $doctor = $this->getDoctor($request);

        $validated = $request->validate([
            'consultation_summary' => [
                'required',
                'string',
                'min:10',
                'max:10000',
            ],
            'diagnosis' => [
                'nullable',
                'string',
                'max:5000',
            ],
            'recommendations' => [
                'nullable',
                'string',
                'max:5000',
            ],
            'follow_up_date' => [
                'nullable',
                'date',
                'after_or_equal:today',
            ],
        ]);

        $message = DB::transaction(function () use (
            $doctor,
            $appointment,
            $validated
        ) {

            // Mengunci jadwal terlebih dahulu
            $schedule = Schedule::query()
                ->whereKey($appointment->schedule_id)
                ->lockForUpdate()
                ->firstOrFail();

            // Memastikan dokter memiliki reservasi ini
            $lockedAppointment = $this->appointmentQuery($doctor)
                ->whereKey($appointment->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Hanya reservasi confirmed yang bisa diselesaikan
            if ($lockedAppointment->status !== 'confirmed') {
                return 'Hanya reservasi yang sudah dikonfirmasi yang dapat diselesaikan.';
            }

            if ($lockedAppointment->consultationRecord()->exists()) {
                return 'Catatan konsultasi untuk reservasi ini sudah tersedia.';
            }

            // Membuat catatan konsultasi
            $lockedAppointment->consultationRecord()->create([
                'consultation_summary' => $validated['consultation_summary'],
                'diagnosis' => $validated['diagnosis'] ?? null,
                'recommendations' => $validated['recommendations'] ?? null,
                'follow_up_date' => $validated['follow_up_date'] ?? null,
            ]);

            // Mengubah status reservasi
            $lockedAppointment->update([
                'status' => 'completed',
            ]);

            return null;
        });

        if ($message !== null) {
            return back()->with('error', $message);
        }

        return redirect()
            ->route('doctor.appointments.show', $appointment)
            ->with('success', 'Konsultasi berhasil diselesaikan.');
    }
}

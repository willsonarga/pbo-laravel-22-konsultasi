<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AppointmentManagementController extends Controller
{
    // Menampilkan seluruh reservasi
    public function index(): View
    {
        $appointments = Appointment::with([
            'patient.user',
            'schedule.doctor.user',
            'schedule.doctor.specialty',
            'consultationRecord',
        ])
            ->latest('booked_at')
            ->paginate(10);

        return view('admin.appointments.index', compact(
            'appointments'
        ));
    }

    // Mengonfirmasi atau menolak reservasi
    public function updateStatus(
        Request $request,
        Appointment $appointment
    ): RedirectResponse {

        $validated = $request->validate([
            'status' => ['required', 'in:confirmed,rejected'],
        ]);

        $message = DB::transaction(function () use (
            $appointment,
            $validated
        ) {

            // Mengunci jadwal terlebih dahulu
            $schedule = Schedule::query()
                ->whereKey($appointment->schedule_id)
                ->lockForUpdate()
                ->firstOrFail();

            // Mengunci reservasi
            $lockedAppointment = Appointment::query()
                ->whereKey($appointment->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Hanya reservasi pending yang bisa diproses
            if ($lockedAppointment->status !== 'pending') {
                return 'Reservasi ini sudah pernah diproses.';
            }

            // Mengonfirmasi reservasi
            if ($validated['status'] === 'confirmed') {

                $otherActive = Appointment::query()
                    ->where('schedule_id', $schedule->id)
                    ->where('id', '<>', $lockedAppointment->id)
                    ->whereIn('status', ['pending', 'confirmed'])
                    ->exists();

                if ($otherActive) {
                    return 'Jadwal sudah memiliki reservasi aktif.';
                }

                $lockedAppointment->update([
                    'status' => 'confirmed',
                ]);

                $schedule->update([
                    'is_available' => false,
                ]);

                return 'Reservasi berhasil dikonfirmasi.';
            }

            // Menolak reservasi
            $lockedAppointment->update([
                'status' => 'rejected',
            ]);

            $hasOtherActive = Appointment::query()
                ->where('schedule_id', $schedule->id)
                ->whereIn('status', ['pending', 'confirmed'])
                ->exists();

            $schedule->update([
                'is_available' => !$hasOtherActive,
            ]);

            return 'Reservasi berhasil ditolak.';
        });

        return redirect()->route('admin.appointments.index')
            ->with(
                str_contains($message, 'berhasil') ? 'success' : 'error',
                $message
            );
    }
}

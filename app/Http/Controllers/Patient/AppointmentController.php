<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Domain\AppointmentData;
use App\Exceptions\ScheduleAlreadyBookedException;
use App\Interfaces\ScheduleInterface;
use App\Models\Appointment;
use App\Models\Schedule;
use App\Services\BookingService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use InvalidArgumentException;

class AppointmentController extends Controller
{
    private ScheduleInterface $scheduleService;

    private BookingService $bookingService;

    public function __construct(
        ScheduleInterface $scheduleService,
        BookingService $bookingService
    ) {
        $this->scheduleService = $scheduleService;
        $this->bookingService = $bookingService;
    }

    // Menampilkan jadwal dokter yang tersedia
    public function schedules(): View
    {
        $now = now();

        $schedules = Schedule::query()
            ->with([
                'doctor.user',
                'doctor.specialty',
            ])
            ->where('is_available', true)

            ->whereHas('doctor', function ($query) {
                $query->where('is_active', true)
                    ->whereHas('specialty', function ($specialty) {
                        $specialty->where('is_active', true);
                    });
            })

            ->where(function ($query) use ($now) {
                $query->whereDate(
                    'schedule_date',
                    '>',
                    $now->toDateString()
                )->orWhere(function ($query) use ($now) {
                    $query->whereDate(
                        'schedule_date',
                        $now->toDateString()
                    )->where(
                        'start_time',
                        '>',
                        $now->format('H:i:s')
                    );
                });
            })

            ->whereDoesntHave('appointments', function ($query) {
                $query->whereIn('status', [
                    'pending',
                    'confirmed',
                ]);
            })

            ->orderBy('schedule_date')
            ->orderBy('start_time')
            ->paginate(10);

        return view('patient.schedules.index', compact('schedules'));
    }

    // Formulir booking
    public function create(Schedule $schedule): View|RedirectResponse
    {
        if (!$this->scheduleService->checkAvailability($schedule->id)) {
            return redirect()->route('patient.schedules.index')
                ->with('error', 'Jadwal dokter sudah tidak tersedia.');
        }

        $schedule->load([
            'doctor.user',
            'doctor.specialty',
        ]);

        return view('patient.schedules.book', compact('schedule'));
    }

    // Memproses booking
    public function store(
        Request $request,
        Schedule $schedule
    ): RedirectResponse {

        $validated = $request->validate([
            'complaint' => ['nullable', 'string', 'max:2000'],
        ]);

        // Mengambil profil pasien dari akun yang sedang login
        $patient = $request->user()->patient;

        if (!$patient) {
            abort(403, 'Profil pasien tidak ditemukan.');
        }

        try {
            // Membuat objek data booking
            $appointmentData = new AppointmentData(
                (int) $patient->id,
                (int) $schedule->id,
                $validated['complaint'] ?? null
            );

            // Menjalankan Service Layer
            $appointment = $this->bookingService->book(
                $appointmentData
            );

        } catch (
            ScheduleAlreadyBookedException |
            InvalidArgumentException $exception
        ) {
            return back()
                ->withInput()
                ->with('error', $exception->getMessage());
        }

        return redirect()->route('patient.appointments.index')
            ->with(
                'success',
                'Reservasi berhasil dibuat. Kode booking: '
                . $appointment->booking_code
            );
    }

    // Menampilkan riwayat booking milik pasien
    public function history(Request $request): View
    {
        $patient = $request->user()->patient;

        if (!$patient) {
            abort(403, 'Profil pasien tidak ditemukan.');
        }

        $appointments = $patient->appointments()
            ->with([
                'schedule.doctor.user',
                'schedule.doctor.specialty',
                'consultationRecord',
            ])
            ->latest('booked_at')
            ->paginate(10);

        return view('patient.appointments.index', compact(
            'appointments'
        ));
    }
}

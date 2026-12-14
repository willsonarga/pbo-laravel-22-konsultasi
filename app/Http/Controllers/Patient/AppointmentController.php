<?php

namespace App\Http\Controllers\Patient;

use App\Models\Specialty;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;
use App\Domain\AppointmentData;
use App\Exceptions\ScheduleAlreadyBookedException;
use App\Interfaces\ScheduleInterface;
use App\Models\Appointment;
use App\Models\Schedule;
use App\Services\BookingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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


    // Menampilkan dan memfilter jadwal dokter
    public function schedules(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],

            'specialty_id' => [
                'nullable',
                'integer',
                'exists:specialties,id',
            ],

            'date' => [
                'nullable',
                'date',
                'after_or_equal:today',
            ],

            'consultation_type' => [
                'nullable',
                Rule::in(['online', 'clinic']),
            ],
        ]);

        $now = now();

        $query = Schedule::query()
            ->with([
                'doctor.user',
                'doctor.specialty',
            ])
            ->where('is_available', true)

            ->whereHas('doctor', function ($doctor) {
                $doctor->where('is_active', true)
                    ->whereHas('specialty', function ($specialty) {
                        $specialty->where('is_active', true);
                    });
            })

            // Menghindari jadwal yang sudah berlalu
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

            // Menghindari reservasi aktif
            ->whereDoesntHave('appointments', function ($query) {
                $query->whereIn('status', [
                    'pending',
                    'confirmed',
                ]);
            });

        // Pencarian nama dokter
        if (!empty($validated['search'])) {
            $search = $validated['search'];

            $query->whereHas('doctor.user', function ($user) use ($search) {
                $user->where('name', 'like', "%{$search}%");
            });
        }

        // Filter spesialisasi
        if (!empty($validated['specialty_id'])) {
            $query->whereHas('doctor', function ($doctor) use ($validated) {
                $doctor->where(
                    'specialty_id',
                    $validated['specialty_id']
                );
            });
        }

        // Filter tanggal praktik
        if (!empty($validated['date'])) {
            $query->whereDate(
                'schedule_date',
                $validated['date']
            );
        }

        // Filter jenis konsultasi
        if (!empty($validated['consultation_type'])) {
            $query->where(
                'consultation_type',
                $validated['consultation_type']
            );
        }

        $schedules = $query
            ->orderBy('schedule_date')
            ->orderBy('start_time')
            ->paginate(10)
            ->withQueryString();

        $specialties = Specialty::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('patient.schedules.index', compact(
            'schedules',
            'specialties'
        ));
    }

    // Formulir booking
    public function create(Schedule $schedule): View|RedirectResponse
    {
        if (!$this->scheduleService->checkAvailability($schedule->id)) {
            return redirect()
                ->route('patient.schedules.index')
                ->with('error', 'Jadwal dokter sudah tidak tersedia.');
        }

        $schedule->load([
            'doctor.user',
            'doctor.specialty',
        ]);

        return view(
            'patient.schedules.book',
            compact('schedule')
        );
    }

    // Memproses booking
    public function store(
        Request $request,
        Schedule $schedule
    ): RedirectResponse {

        $validated = $request->validate([
            'complaint' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        // Mengambil profil pasien dari akun yang login
        $patient = $request->user()->patient;

        if (!$patient) {
            abort(403, 'Profil pasien tidak ditemukan.');
        }

        try {
            $appointmentData = new AppointmentData(
                (int) $patient->id,
                (int) $schedule->id,
                $validated['complaint'] ?? null
            );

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

        return redirect()
            ->route('patient.appointments.index')
            ->with(
                'success',
                'Reservasi berhasil dibuat. Kode booking: '
                    . $appointment->booking_code
            );
    }

    // Menampilkan riwayat booking pasien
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

        return view(
            'patient.appointments.index',
            compact('appointments')
        );
    }

    // Membatalkan reservasi milik pasien
    public function cancel(
        Request $request,
        Appointment $appointment
    ): RedirectResponse {

        $validated = $request->validate([
            'cancellation_reason' => [
                'nullable',
                'string',
                'max:500',
            ],
        ]);

        $patient = $request->user()->patient;

        if (!$patient) {
            abort(403, 'Profil pasien tidak ditemukan.');
        }

        // Memastikan reservasi dimiliki pasien yang login
        $ownedAppointment = $patient->appointments()
            ->whereKey($appointment->id)
            ->firstOrFail();

        $message = DB::transaction(function () use (
            $ownedAppointment,
            $validated
        ) {

            // Mengunci jadwal terlebih dahulu
            $schedule = Schedule::query()
                ->whereKey($ownedAppointment->schedule_id)
                ->lockForUpdate()
                ->firstOrFail();

            // Mengunci reservasi
            $lockedAppointment = Appointment::query()
                ->whereKey($ownedAppointment->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Memastikan status masih bisa dibatalkan
            if (!in_array(
                $lockedAppointment->status,
                ['pending', 'confirmed'],
                true
            )) {
                return 'Reservasi ini tidak dapat dibatalkan.';
            }

            // Mengubah status reservasi
            $lockedAppointment->update([
                'status' => 'cancelled',
                'cancelled_at' => now(),
                'cancellation_reason' =>
                $validated['cancellation_reason'] ?? null,
            ]);

            // Memeriksa reservasi aktif lainnya
            $hasOtherActive = Appointment::query()
                ->where('schedule_id', $schedule->id)
                ->whereIn('status', [
                    'pending',
                    'confirmed',
                ])
                ->exists();

            // Memeriksa apakah jadwal masih bisa dibuka
            $scheduleStillValid =
                $schedule->schedule_date->toDateString()
                > now()->toDateString()
                ||
                (
                    $schedule->schedule_date->toDateString()
                    === now()->toDateString()
                    && $schedule->start_time > now()->format('H:i:s')
                );

            $doctorStillActive = $schedule->doctor()
                ->where('is_active', true)
                ->whereHas('specialty', function ($query) {
                    $query->where('is_active', true);
                })
                ->exists();

            $schedule->update([
                'is_available' => (
                    !$hasOtherActive
                    && $scheduleStillValid
                    && $doctorStillActive
                ),
            ]);

            return 'Reservasi berhasil dibatalkan.';
        });

        return redirect()
            ->route('patient.appointments.index')
            ->with(
                $message === 'Reservasi berhasil dibatalkan.'
                    ? 'success'
                    : 'error',
                $message
            );
    }
}

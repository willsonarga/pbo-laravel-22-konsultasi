<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Interfaces\ScheduleInterface;
use App\Models\Doctor;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    private ScheduleInterface $scheduleService;

    public function __construct(ScheduleInterface $scheduleService)
    {
        $this->scheduleService = $scheduleService;
    }

    // Menampilkan seluruh jadwal praktik
    public function index(): View
    {
        $schedules = Schedule::with([
            'doctor.user',
            'doctor.specialty',
        ])
            ->latest('schedule_date')
            ->orderBy('start_time')
            ->paginate(10);

        return view('admin.schedules.index', compact('schedules'));
    }

    // Form tambah jadwal
    public function create(): View
    {
        $schedule = new Schedule();

        $doctors = Doctor::with(['user', 'specialty'])
            ->where('is_active', true)
            ->orderBy('id')
            ->get();

        return view('admin.schedules.create', compact(
            'schedule',
            'doctors'
        ));
    }

    // Membuat jadwal praktik
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateSchedule($request);

        // Memeriksa jadwal yang bertabrakan
        $hasConflict = $this->scheduleService->hasTimeConflict(
            (int) $validated['doctor_id'],
            $validated['schedule_date'],
            $validated['start_time'],
            $validated['end_time']
        );

        if ($hasConflict) {
            return back()
                ->withInput()
                ->with('error', 'Jadwal dokter bertabrakan dengan jadwal lain.');
        }

        Schedule::create($validated);

        return redirect()->route('admin.schedules.index')
            ->with('success', 'Jadwal praktik berhasil ditambahkan.');
    }

    // Form edit jadwal
    public function edit(Schedule $schedule): View|RedirectResponse
    {
        // Jadwal yang sudah memiliki reservasi tidak boleh diubah
        if ($schedule->appointments()->exists()) {
            return redirect()->route('admin.schedules.index')
                ->with('error', 'Jadwal yang memiliki riwayat reservasi tidak dapat diubah.');
        }

        $doctors = Doctor::with(['user', 'specialty'])
            ->where(function ($query) use ($schedule) {
                $query->where('is_active', true)
                    ->orWhere('id', $schedule->doctor_id);
            })
            ->orderBy('id')
            ->get();

        return view('admin.schedules.edit', compact(
            'schedule',
            'doctors'
        ));
    }

    // Memperbarui jadwal
    public function update(
        Request $request,
        Schedule $schedule
    ): RedirectResponse {

        if ($schedule->appointments()->exists()) {
            return back()->with(
                'error',
                'Jadwal yang memiliki riwayat reservasi tidak dapat diubah.'
            );
        }

        $validated = $this->validateSchedule($request, $schedule);

        $hasConflict = $this->scheduleService->hasTimeConflict(
            (int) $validated['doctor_id'],
            $validated['schedule_date'],
            $validated['start_time'],
            $validated['end_time'],
            $schedule->id
        );

        if ($hasConflict) {
            return back()
                ->withInput()
                ->with('error', 'Jadwal dokter bertabrakan dengan jadwal lain.');
        }

        $schedule->update($validated);

        return redirect()->route('admin.schedules.index')
            ->with('success', 'Jadwal praktik berhasil diperbarui.');
    }

    // Menghapus jadwal
    public function destroy(Schedule $schedule): RedirectResponse
    {
        if ($schedule->appointments()->exists()) {
            return back()->with(
                'error',
                'Jadwal tidak dapat dihapus karena memiliki riwayat reservasi.'
            );
        }

        $schedule->delete();

        return redirect()->route('admin.schedules.index')
            ->with('success', 'Jadwal praktik berhasil dihapus.');
    }

    // Validasi data jadwal
    private function validateSchedule(
        Request $request,
        ?Schedule $schedule = null
    ): array {

        $doctorRule = Rule::exists('doctors', 'id')
            ->where(function ($query) use ($schedule) {
                $query->where('is_active', true);

                if ($schedule) {
                    $query->orWhere('id', $schedule->doctor_id);
                }
            });

        return $request->validate([
            'doctor_id' => [
                'required',
                'integer',
                $doctorRule,
            ],

            'schedule_date' => [
                'required',
                'date',
                'after_or_equal:today',
            ],

            'start_time' => [
                'required',
                'date_format:H:i',
                function ($attribute, $value, $fail) use ($request) {
                    if (
                        $request->input('schedule_date') === now()->toDateString()
                        && $value <= now()->format('H:i')
                    ) {
                        $fail('Jam mulai harus lebih besar dari waktu sekarang.');
                    }
                },
            ],

            'end_time' => [
                'required',
                'date_format:H:i',
                function ($attribute, $value, $fail) use ($request) {
                    $startTime = $request->input('start_time');

                    if ($startTime && $value <= $startTime) {
                        $fail('Jam selesai harus lebih besar dari jam mulai.');
                    }
                },
            ],

            'consultation_type' => [
                'required',
                Rule::in(['online', 'clinic']),
            ],

            'notes' => ['nullable', 'string'],
        ]);
    }
}

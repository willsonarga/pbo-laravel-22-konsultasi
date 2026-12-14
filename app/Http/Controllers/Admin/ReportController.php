<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        // Validasi filter tanggal konsultasi.
        $validated = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        $startDate = $validated['start_date'] ?? null;
        $endDate = $validated['end_date'] ?? null;

        // Filter berdasarkan tanggal praktik dokter.
        $dateFilter = function ($query) use ($startDate, $endDate) {
            if ($startDate) {
                $query->whereDate('schedule_date', '>=', $startDate);
            }

            if ($endDate) {
                $query->whereDate('schedule_date', '<=', $endDate);
            }
        };

        // Query dasar untuk semua laporan reservasi.
        $baseQuery = Appointment::query()
            ->whereHas('schedule', $dateFilter);

        // Ringkasan jumlah reservasi berdasarkan status.
        $summary = [
            'total' => (clone $baseQuery)->count(),

            'pending' => (clone $baseQuery)
                ->where('status', 'pending')
                ->count(),

            'confirmed' => (clone $baseQuery)
                ->where('status', 'confirmed')
                ->count(),

            'rejected' => (clone $baseQuery)
                ->where('status', 'rejected')
                ->count(),

            'cancelled' => (clone $baseQuery)
                ->where('status', 'cancelled')
                ->count(),

            'completed' => (clone $baseQuery)
                ->where('status', 'completed')
                ->count(),
        ];

        // Rekapitulasi reservasi masing-masing dokter.
        $doctorSummary = DB::table('doctors')
            ->join('users', 'users.id', '=', 'doctors.user_id')
            ->leftJoin(
                'specialties',
                'specialties.id',
                '=',
                'doctors.specialty_id'
            )
            ->leftJoin('schedules', function ($join) use (
                $startDate,
                $endDate
            ) {
                $join->on(
                    'schedules.doctor_id',
                    '=',
                    'doctors.id'
                );

                if ($startDate) {
                    $join->whereDate(
                        'schedules.schedule_date',
                        '>=',
                        $startDate
                    );
                }

                if ($endDate) {
                    $join->whereDate(
                        'schedules.schedule_date',
                        '<=',
                        $endDate
                    );
                }
            })
            ->leftJoin(
                'appointments',
                'appointments.schedule_id',
                '=',
                'schedules.id'
            )
            ->select(
                'doctors.id',
                'users.name as doctor_name',
                'specialties.name as specialty_name',
                DB::raw('COUNT(appointments.id) as total_appointments'),
                DB::raw("
                    SUM(
                        CASE
                            WHEN appointments.status = 'completed'
                            THEN 1
                            ELSE 0
                        END
                    ) as completed_appointments
                ")
            )
            ->groupBy(
                'doctors.id',
                'users.name',
                'specialties.name'
            )
            ->orderByDesc('total_appointments')
            ->orderBy('users.name')
            ->get();

        // Daftar reservasi untuk tabel laporan.
        $appointments = (clone $baseQuery)
            ->with([
                'patient.user',
                'schedule.doctor.user',
                'schedule.doctor.specialty',
            ])
            ->latest('booked_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.reports.index', compact(
            'summary',
            'doctorSummary',
            'appointments',
            'startDate',
            'endDate'
        ));
    }
}

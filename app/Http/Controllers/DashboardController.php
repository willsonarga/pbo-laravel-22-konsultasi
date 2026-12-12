<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    // Dashboard Admin
    public function admin(): View
    {
        return view('dashboard.admin', [
            'userCount' => User::count(),
            'doctorCount' => Doctor::count(),
            'patientCount' => Patient::count(),
            'appointmentCount' => Appointment::count(),
        ]);
    }

    // Dashboard Pasien
    public function patient(Request $request): View
    {
        $patient = $request->user()->patient;

        if (!$patient) {
            abort(404, 'Profil pasien tidak ditemukan.');
        }

        $recentAppointments = $patient->appointments()
            ->with([
                'schedule.doctor.user',
                'schedule.doctor.specialty',
            ])
            ->latest('booked_at')
            ->take(5)
            ->get();

        return view('dashboard.patient', compact(
            'patient',
            'recentAppointments'
        ));
    }
}

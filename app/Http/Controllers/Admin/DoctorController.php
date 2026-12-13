<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Specialty;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DoctorController extends Controller
{
    // Menampilkan daftar dokter
    public function index(): View
    {
        $doctors = Doctor::with(['user', 'specialty'])
            ->latest()
            ->paginate(10);

        return view('admin.doctors.index', compact('doctors'));
    }

    // Form tambah dokter
    public function create(): View
    {
        $doctor = new Doctor();

        $specialties = Specialty::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.doctors.create', compact(
            'doctor',
            'specialties'
        ));
    }

    // Menyimpan dokter beserta akun pengguna
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email'
            ],

            'password' => [
                'required',
                'string',
                'min:8'
            ],

            'specialty_id' => [
                'required',
                'exists:specialties,id'
            ],

            'license_number' => [
                'required',
                'string',
                'max:50',
                'unique:doctors,license_number'
            ],

            'phone' => ['nullable', 'string', 'max:20'],

            'bio' => ['nullable', 'string'],

            'consultation_fee' => [
                'required',
                'numeric',
                'min:0'
            ],
        ]);

        $isActive = $request->boolean('is_active');

        DB::transaction(function () use ($validated, $isActive) {

            // Membuat akun pengguna
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $validated['password'],
            ]);

            // Mengubah role menjadi doctor
            $user->forceFill([
                'role' => 'doctor',
            ])->save();

            // Membuat profil dokter
            Doctor::create([
                'user_id' => $user->id,
                'specialty_id' => $validated['specialty_id'],
                'license_number' => $validated['license_number'],
                'phone' => $validated['phone'] ?? null,
                'bio' => $validated['bio'] ?? null,
                'consultation_fee' => $validated['consultation_fee'],
                'is_active' => $isActive,
            ]);
        });

        return redirect()->route('admin.doctors.index')
            ->with('success', 'Dokter berhasil ditambahkan.');
    }

    // Form edit dokter
    public function edit(Doctor $doctor): View
    {
        $specialties = Specialty::where('is_active', true)
            ->orWhere('id', $doctor->specialty_id)
            ->orderBy('name')
            ->get();

        return view('admin.doctors.edit', compact(
            'doctor',
            'specialties'
        ));
    }

    // Memperbarui dokter dan akun pengguna
    public function update(
        Request $request,
        Doctor $doctor
    ): RedirectResponse {

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')
                    ->ignore($doctor->user_id)
            ],

            'password' => [
                'nullable',
                'string',
                'min:8'
            ],

            'specialty_id' => [
                'required',
                'exists:specialties,id'
            ],

            'license_number' => [
                'required',
                'string',
                'max:50',
                Rule::unique('doctors', 'license_number')
                    ->ignore($doctor->id)
            ],

            'phone' => ['nullable', 'string', 'max:20'],

            'bio' => ['nullable', 'string'],

            'consultation_fee' => [
                'required',
                'numeric',
                'min:0'
            ],
        ]);

        $isActive = $request->boolean('is_active');

        DB::transaction(function () use (
            $doctor,
            $validated,
            $isActive
        ) {

            // Memperbarui akun pengguna
            $doctor->user->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
            ]);

            // Password hanya diperbarui jika diisi
            if (!empty($validated['password'])) {
                $doctor->user->update([
                    'password' => $validated['password'],
                ]);
            }

            // Memperbarui profil dokter
            $doctor->update([
                'specialty_id' => $validated['specialty_id'],
                'license_number' => $validated['license_number'],
                'phone' => $validated['phone'] ?? null,
                'bio' => $validated['bio'] ?? null,
                'consultation_fee' => $validated['consultation_fee'],
                'is_active' => $isActive,
            ]);
        });

        return redirect()->route('admin.doctors.index')
            ->with('success', 'Data dokter berhasil diperbarui.');
    }

    // Menghapus dokter
    public function destroy(Doctor $doctor): RedirectResponse
    {
        // Dokter yang masih mempunyai jadwal tidak boleh dihapus
        if ($doctor->schedules()->exists()) {
            return back()->with(
                'error',
                'Dokter tidak dapat dihapus karena masih memiliki jadwal praktik.'
            );
        }

        DB::transaction(function () use ($doctor) {

            $user = $doctor->user;

            $doctor->delete();

            // Hapus akun setelah profil dokter dihapus
            $user->delete();
        });

        return redirect()->route('admin.doctors.index')
            ->with('success', 'Data dokter berhasil dihapus.');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Specialty;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SpecialtyController extends Controller
{
    // Menampilkan daftar spesialisasi
    public function index(): View
    {
        $specialties = Specialty::withCount('doctors')
            ->latest()
            ->get();

        return view('admin.specialties.index', compact('specialties'));
    }

    // Menampilkan formulir tambah
    public function create(): View
    {
        $specialty = new Specialty();

        return view('admin.specialties.create', compact('specialty'));
    }

    // Menyimpan spesialisasi baru
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:specialties,name'],
            'description' => ['nullable', 'string'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        Specialty::create($validated);

        return redirect()->route('admin.specialties.index')
            ->with('success', 'Spesialisasi berhasil ditambahkan.');
    }

    // Menampilkan formulir edit
    public function edit(Specialty $specialty): View
    {
        return view('admin.specialties.edit', compact('specialty'));
    }

    // Memperbarui spesialisasi
    public function update(Request $request, Specialty $specialty): RedirectResponse
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('specialties', 'name')->ignore($specialty->id),
            ],
            'description' => ['nullable', 'string'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $specialty->update($validated);

        return redirect()->route('admin.specialties.index')
            ->with('success', 'Spesialisasi berhasil diperbarui.');
    }

    // Menghapus spesialisasi
    public function destroy(Specialty $specialty): RedirectResponse
    {
        // Spesialisasi yang masih digunakan dokter tidak boleh dihapus
        if ($specialty->doctors()->exists()) {
            return back()->with(
                'error',
                'Spesialisasi tidak dapat dihapus karena masih digunakan dokter.'
            );
        }

        $specialty->delete();

        return redirect()->route('admin.specialties.index')
            ->with('success', 'Spesialisasi berhasil dihapus.');
    }
}

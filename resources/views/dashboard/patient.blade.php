@extends('layouts.app')

@section('title', 'Dashboard Pasien')

@section('content')

<div class="card">
    <h1>Dashboard Pasien</h1>
    <p>Selamat datang, {{ auth()->user()->name }}.</p>
    <p>Di sini kamu dapat mengelola konsultasi dan melihat riwayat reservasi.</p>
</div>

<div class="card">
    <h2>Profil Pasien</h2>
    <p>Nomor profil: {{ $patient->id }}</p>
    <p>Telepon: {{ $patient->phone ?? 'Belum diisi' }}</p>
</div>


<div class="card">
    <h2>Menu Pasien</h2>

    <a
        href="{{ route('patient.schedules.index') }}"
        class="button">
        Cari Jadwal Dokter
    </a>

    <a
        href="{{ route('patient.appointments.index') }}"
        class="button">
        Riwayat Booking
    </a>
</div>

<div class="card">
    <h2>Reservasi Terbaru</h2>

    @forelse($recentAppointments as $appointment)
    <div style="padding:12px 0; border-bottom:1px solid #eee">
        <strong>{{ $appointment->booking_code }}</strong>

        <p>Status: {{ ucfirst($appointment->status) }}</p>

        <p>
            Dokter:
            {{ $appointment->schedule?->doctor?->user?->name ?? '-' }}
        </p>
    </div>
    @empty
    <p>Belum ada reservasi konsultasi.</p>
    <p>Fitur booking dokter akan segera tersedia.</p>
    @endforelse
</div>

@endsection
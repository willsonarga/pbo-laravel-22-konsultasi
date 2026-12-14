@extends('layouts.app')

@section('title', 'Dashboard Dokter')

@section('content')

<div class="card">
    <h1>Dashboard Dokter</h1>

    <h2>Dr. {{ $doctor->user->name }}</h2>

    <p>
        Spesialisasi: {{ $doctor->specialty->name }}
    </p>

    <p>
        Nomor lisensi: {{ $doctor->license_number }}
    </p>
</div>

<div class="stats">

    <div class="card stat">
        <p>Total Reservasi</p>
        <h2>{{ $totalAppointments }}</h2>
    </div>

    <div class="card stat">
        <p>Menunggu</p>
        <h2>{{ $pendingAppointments }}</h2>
    </div>

    <div class="card stat">
        <p>Dikonfirmasi</p>
        <h2>{{ $confirmedAppointments }}</h2>
    </div>

    <div class="card stat">
        <p>Selesai</p>
        <h2>{{ $completedAppointments }}</h2>
    </div>

</div>

<div class="card">
    <h2>Menu Dokter</h2>

    <a href="{{ route('doctor.appointments.index') }}" class="button">
        Lihat Reservasi Pasien
    </a>
</div>

@endsection

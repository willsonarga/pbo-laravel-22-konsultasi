@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')

<div class="card">
    <h1>Dashboard Administrator</h1>
    <p>Selamat datang, {{ auth()->user()->name }}.</p>
    <p>Kelola informasi dan aktivitas sistem konsultasi dokter.</p>
</div>

<div class="stats">
    <div class="card stat">
        <p>Total Pengguna</p>
        <h2>{{ $userCount }}</h2>
    </div>

    <div class="card stat">
        <p>Total Dokter</p>
        <h2>{{ $doctorCount }}</h2>
    </div>

    <div class="card stat">
        <p>Total Pasien</p>
        <h2>{{ $patientCount }}</h2>
    </div>

    <div class="card stat">
        <p>Total Reservasi</p>
        <h2>{{ $appointmentCount }}</h2>
    </div>
</div>

<div class="card">
    <h2>Panel Pengelolaan</h2>
    <p>
        Dashboard ini akan menjadi pusat pengelolaan dokter,
        spesialisasi, jadwal, dan reservasi.
    </p>
    <p>Fitur pengelolaan akan kita bangun pada tahap berikutnya.</p>
</div>


<div class="card">
    <h2>Menu Pengelolaan</h2>

    <a href="{{ route('admin.specialties.index') }}" class="button">
        Kelola Spesialisasi Dokter
    </a>

    <a href="{{ route('admin.doctors.index') }}" class="button">
        Kelola Dokter
    </a>

    <a href="{{ route('admin.schedules.index') }}" class="button">
        Kelola Jadwal Praktik
    </a>

    <a href="{{ route('admin.appointments.index') }}" class="button">
        Kelola Reservasi
    </a>
</div>

@endsection

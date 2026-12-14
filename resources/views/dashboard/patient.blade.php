@extends('layouts.app')

@section('title', 'Dashboard Pasien')

@section('content')

@php
$statusLabels = [
'pending' => 'Menunggu',
'confirmed' => 'Dikonfirmasi',
'rejected' => 'Ditolak',
'cancelled' => 'Dibatalkan',
'completed' => 'Selesai',
];
@endphp

<style>
    .patient-hero {
        position: relative;
        overflow: hidden;
        padding: 30px;
        margin-bottom: 23px;
        border-radius: 16px;
        background: linear-gradient(120deg, #142d4e, #2476c7);
        color: white;
    }

    .patient-hero::after {
        content: "";
        position: absolute;
        width: 190px;
        height: 190px;
        right: -55px;
        bottom: -120px;
        border: 30px solid #ffffff18;
        border-radius: 50%;
    }

    .patient-hero h1 {
        margin: 0 0 8px;
        color: white;
        font-size: 25px;
    }

    .patient-hero p {
        max-width: 550px;
        margin: 0;
        color: #dceafa;
    }

    .patient-hero-label {
        display: inline-block;
        padding: 5px 10px;
        margin-bottom: 12px;
        border-radius: 20px;
        background: #ffffff20;
        color: white;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1px;
    }

    .patient-quick-actions {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 15px;
        margin-bottom: 25px;
    }

    .patient-action-card {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 20px;
        background: white;
        border: 1px solid var(--border);
        border-radius: 14px;
        box-shadow: var(--shadow);
        transition: .2s ease;
    }

    .patient-action-card:hover {
        transform: translateY(-3px);
        border-color: #b9d5f1;
    }

    .patient-action-icon {
        display: grid;
        place-items: center;
        flex: 0 0 45px;
        width: 45px;
        height: 45px;
        border-radius: 12px;
        background: var(--blue-soft);
        color: var(--blue);
        font-size: 21px;
    }

    .patient-action-card h3 {
        margin: 0 0 4px;
        font-size: 14px;
    }

    .patient-action-card p {
        margin: 0;
        font-size: 11px;
    }

    .patient-section-heading {
        margin: 27px 0 15px;
    }

    .patient-section-heading h2 {
        margin: 0 0 3px;
        font-size: 18px;
    }

    .patient-section-heading p {
        margin: 0;
        font-size: 12px;
    }

    .patient-profile {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 15px;
    }

    .patient-profile-item {
        padding: 15px;
        border-radius: 10px;
        background: #f5f8fc;
    }

    .patient-profile-item small {
        display: block;
        margin-bottom: 4px;
        color: var(--muted);
        font-size: 11px;
    }

    .patient-profile-item strong {
        color: var(--navy);
        font-size: 14px;
    }

    .patient-appointment {
        padding: 17px;
        border: 1px solid var(--border);
        border-radius: 12px;
        margin-bottom: 12px;
        background: white;
    }

    .patient-appointment:last-child {
        margin-bottom: 0;
    }

    .patient-appointment-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
    }

    .patient-booking-code {
        color: var(--navy);
        font-size: 13px;
        font-weight: 800;
    }

    .patient-appointment p {
        margin: 8px 0 0;
        font-size: 12px;
    }

    .patient-appointment strong {
        color: #40516a;
    }

    .badge {
        white-space: nowrap;
    }

    .patient-empty {
        padding: 30px 15px;
        text-align: center;
        border: 1px dashed #d5dfeb;
        border-radius: 12px;
        background: #f9fbfe;
    }

    .patient-empty-icon {
        margin-bottom: 10px;
        color: var(--blue);
        font-size: 35px;
    }

    .patient-empty h3 {
        margin: 0 0 5px;
        font-size: 15px;
    }

    .patient-empty p {
        margin: 0;
        font-size: 12px;
    }

    @media(max-width: 600px) {
        .patient-hero {
            padding: 23px 19px;
        }

        .patient-hero h1 {
            font-size: 22px;
        }

        .patient-quick-actions {
            grid-template-columns: 1fr;
            gap: 11px;
        }

        .patient-profile {
            grid-template-columns: 1fr;
        }
    }
</style>

{{-- Sambutan --}}
<div class="patient-hero">
    <span class="patient-hero-label">PATIENT PORTAL</span>

    <h1>Halo, {{ auth()->user()->name }}!</h1>

    <p>
        Selamat datang di HealthConsult.
        Temukan jadwal dokter, buat reservasi konsultasi,
        dan pantau riwayat konsultasimu dari satu tempat.
    </p>
</div>

{{-- Akses cepat --}}
<div class="patient-section-heading">
    <h2>Akses Cepat</h2>
    <p>Pilih layanan yang ingin kamu gunakan.</p>
</div>

<div class="patient-quick-actions">

    <a
        href="{{ route('patient.schedules.index') }}"
        class="patient-action-card">
        <div class="patient-action-icon">⌕</div>

        <div>
            <h3>Cari Jadwal Dokter</h3>
            <p>Temukan dokter dan jadwal konsultasi yang tersedia.</p>
        </div>
    </a>

    <a
        href="{{ route('patient.appointments.index') }}"
        class="patient-action-card">
        <div class="patient-action-icon">▤</div>

        <div>
            <h3>Riwayat Reservasi</h3>
            <p>Lihat status dan informasi booking sebelumnya.</p>
        </div>
    </a>

</div>

{{-- Profil pasien --}}
<div class="patient-section-heading">
    <h2>Profil Pasien</h2>
    <p>Informasi dasar profil pasien yang terhubung dengan akunmu.</p>
</div>

<div class="card">
    <div class="patient-profile">

        <div class="patient-profile-item">
            <small>Nomor Profil</small>
            <strong>#{{ $patient->id }}</strong>
        </div>

        <div class="patient-profile-item">
            <small>Nomor Telepon</small>
            <strong>{{ $patient->phone ?? 'Belum diisi' }}</strong>
        </div>

    </div>
</div>

{{-- Reservasi terbaru --}}
<div class="patient-section-heading">
    <h2>Reservasi Terbaru</h2>
    <p>Pantau perkembangan reservasi konsultasimu.</p>
</div>

<div class="card">

    @forelse($recentAppointments as $appointment)

    <div class="patient-appointment">

        <div class="patient-appointment-top">

            <span class="patient-booking-code">
                {{ $appointment->booking_code }}
            </span>

            <span class="badge badge-{{ $appointment->status }}">
                {{ $statusLabels[$appointment->status] ?? ucfirst($appointment->status) }}
            </span>

        </div>

        <p>
            Dokter:
            <strong>
                {{ $appointment->schedule?->doctor?->user?->name ?? '-' }}
            </strong>
        </p>

        <p>
            Tanggal konsultasi:

            <strong>
                @if($appointment->schedule?->schedule_date)
                {{ \Illuminate\Support\Carbon::parse($appointment->schedule->schedule_date)->format('d-m-Y') }}
                @else
                -
                @endif
            </strong>
        </p>

        <p>
            Jam:

            <strong>
                {{ $appointment->schedule?->start_time ?? '-' }}
                -
                {{ $appointment->schedule?->end_time ?? '-' }}
            </strong>
        </p>

    </div>

    @empty

    <div class="patient-empty">

        <div class="patient-empty-icon">▤</div>

        <h3>Belum Ada Reservasi</h3>

        <p>
            Kamu belum memiliki riwayat reservasi konsultasi.
            Mulai dengan mencari jadwal dokter yang tersedia.
        </p>

        <a
            href="{{ route('patient.schedules.index') }}"
            class="button">
            Cari Dokter →
        </a>

    </div>

    @endforelse

    @if($recentAppointments->isNotEmpty())
    <div style="margin-top: 17px;">
        <a
            href="{{ route('patient.appointments.index') }}"
            class="button button-secondary">
            Lihat Semua Reservasi
        </a>
    </div>
    @endif

</div>

@endsection

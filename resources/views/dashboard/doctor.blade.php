@extends('layouts.app')

@section('title', 'Dashboard Dokter')

@section('content')

<style>
    .doctor-hero {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        padding: 28px;
        margin-bottom: 24px;
        border-radius: 16px;
        color: white;
        background: linear-gradient(120deg, #142d4e, #2476c7);
    }

    .doctor-hero h1 {
        margin: 0 0 8px;
        color: white;
        font-size: 25px;
    }

    .doctor-hero p {
        margin: 0;
        color: #dceafa;
    }

    .doctor-label {
        display: inline-block;
        margin-bottom: 12px;
        padding: 5px 10px;
        border-radius: 20px;
        background: #ffffff20;
        color: white;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1px;
    }

    .doctor-hero-icon {
        display: grid;
        place-items: center;
        flex: 0 0 75px;
        width: 75px;
        height: 75px;
        border: 1px solid #ffffff40;
        border-radius: 20px;
        background: #ffffff18;
        color: white;
        font-size: 35px;
    }

    .doctor-profile-card {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 21px;
        margin-bottom: 24px;
        background: white;
        border: 1px solid var(--border);
        border-radius: 14px;
        box-shadow: var(--shadow);
    }

    .doctor-profile-avatar {
        display: grid;
        place-items: center;
        flex: 0 0 55px;
        width: 55px;
        height: 55px;
        border-radius: 15px;
        background: var(--blue-soft);
        color: var(--blue);
        font-size: 23px;
        font-weight: 800;
    }

    .doctor-profile-card h2 {
        margin: 0 0 3px;
        font-size: 17px;
    }

    .doctor-profile-card p {
        margin: 0;
        font-size: 12px;
    }

    .doctor-license {
        margin-left: auto;
        text-align: right;
    }

    .doctor-license small {
        display: block;
        color: var(--muted);
        font-size: 11px;
    }

    .doctor-license strong {
        color: var(--navy);
        font-size: 12px;
    }

    .doctor-section-heading {
        margin: 27px 0 15px;
    }

    .doctor-section-heading h2 {
        margin: 0 0 3px;
        font-size: 18px;
    }

    .doctor-section-heading p {
        margin: 0;
        font-size: 12px;
    }

    .doctor-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 15px;
    }

    .doctor-stat {
        padding: 19px;
        background: white;
        border: 1px solid var(--border);
        border-radius: 14px;
        box-shadow: var(--shadow);
    }

    .doctor-stat-icon {
        display: grid;
        place-items: center;
        width: 39px;
        height: 39px;
        margin-bottom: 13px;
        border-radius: 11px;
        background: var(--blue-soft);
        color: var(--blue);
        font-size: 19px;
    }

    .doctor-stat p {
        margin: 0;
        color: var(--muted);
        font-size: 12px;
        font-weight: 600;
    }

    .doctor-stat h2 {
        margin: 5px 0 0;
        color: var(--navy);
        font-size: 29px;
    }

    .doctor-action {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        padding: 23px;
        margin-top: 23px;
        border: 1px solid #d5e8f9;
        border-radius: 14px;
        background: #eaf4fc;
    }

    .doctor-action h3 {
        margin: 0 0 5px;
        font-size: 16px;
    }

    .doctor-action p {
        margin: 0;
        font-size: 12px;
    }

    @media(max-width: 800px) {
        .doctor-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media(max-width: 550px) {
        .doctor-hero {
            padding: 22px;
        }

        .doctor-hero h1 {
            font-size: 21px;
        }

        .doctor-hero-icon {
            display: none;
        }

        .doctor-profile-card {
            align-items: flex-start;
            flex-wrap: wrap;
        }

        .doctor-license {
            width: 100%;
            margin-left: 71px;
            text-align: left;
        }

        .doctor-action {
            align-items: flex-start;
            flex-direction: column;
        }

        .doctor-stats {
            gap: 10px;
        }

        .doctor-stat {
            padding: 15px;
        }

        .doctor-stat h2 {
            font-size: 25px;
        }
    }
</style>

{{-- Sambutan dokter --}}
<div class="doctor-hero">
    <div>
        <span class="doctor-label">DOCTOR PORTAL</span>

        <h1>Selamat bertugas, Dr. {{ $doctor->user->name }}!</h1>

        <p>
            Pantau reservasi pasien, kelola konsultasi,
            dan dokumentasikan hasil konsultasi melalui portal dokter.
        </p>
    </div>

    <div class="doctor-hero-icon">✚</div>
</div>

{{-- Informasi profil --}}
<div class="doctor-profile-card">

    <div class="doctor-profile-avatar">
        {{ strtoupper(substr($doctor->user->name, 0, 1)) }}
    </div>

    <div>
        <h2>Dr. {{ $doctor->user->name }}</h2>
        <p>{{ $doctor->specialty->name }}</p>
    </div>

    <div class="doctor-license">
        <small>Nomor Lisensi</small>
        <strong>{{ $doctor->license_number }}</strong>
    </div>

</div>

{{-- Statistik reservasi --}}
<div class="doctor-section-heading">
    <h2>Ringkasan Aktivitas</h2>
    <p>Statistik reservasi pasien yang terhubung dengan akun dokter.</p>
</div>

<div class="doctor-stats">

    <div class="doctor-stat">
        <div class="doctor-stat-icon">▤</div>
        <p>Total Reservasi</p>
        <h2>{{ number_format($totalAppointments) }}</h2>
    </div>

    <div class="doctor-stat">
        <div class="doctor-stat-icon">◷</div>
        <p>Menunggu</p>
        <h2>{{ number_format($pendingAppointments) }}</h2>
    </div>

    <div class="doctor-stat">
        <div class="doctor-stat-icon">✓</div>
        <p>Dikonfirmasi</p>
        <h2>{{ number_format($confirmedAppointments) }}</h2>
    </div>

    <div class="doctor-stat">
        <div class="doctor-stat-icon">✚</div>
        <p>Selesai</p>
        <h2>{{ number_format($completedAppointments) }}</h2>
    </div>

</div>

{{-- Akses reservasi --}}
<div class="doctor-action">

    <div>
        <h3>Kelola Reservasi Pasien</h3>
        <p>
            Periksa data pasien, lihat detail jadwal,
            dan lengkapi catatan konsultasi.
        </p>
    </div>

    <a href="{{ route('doctor.appointments.index') }}" class="button">
        Lihat Reservasi →
    </a>

</div>

@endsection

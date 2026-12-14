@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')

<style>
    .admin-welcome {
        position: relative;
        overflow: hidden;
        padding: 30px;
        margin-bottom: 24px;
        border-radius: 17px;
        color: white;
        background: linear-gradient(120deg, #142d4e, #2476c7);
    }

    .admin-welcome::after {
        content: "";
        position: absolute;
        width: 220px;
        height: 220px;
        right: -65px;
        top: -100px;
        border: 35px solid #ffffff12;
        border-radius: 50%;
    }

    .admin-welcome h1 {
        color: white;
        margin: 0 0 8px;
        font-size: 26px;
    }

    .admin-welcome p {
        max-width: 540px;
        margin: 0;
        color: #dceafa;
    }

    .welcome-label {
        display: inline-block;
        padding: 5px 10px;
        margin-bottom: 13px;
        border-radius: 20px;
        background: #ffffff20;
        color: white;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .5px;
    }

    .section-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin: 28px 0 15px;
    }

    .section-heading h2 {
        margin: 0;
        font-size: 18px;
    }

    .section-heading p {
        margin: 3px 0 0;
        font-size: 12px;
    }

    .admin-stat-card {
        position: relative;
        min-height: 135px;
        padding: 20px;
        background: white;
        border: 1px solid var(--border);
        border-radius: 14px;
        box-shadow: var(--shadow);
    }

    .admin-stat-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .admin-stat-icon {
        display: grid;
        place-items: center;
        width: 40px;
        height: 40px;
        border-radius: 11px;
        background: var(--blue-soft);
        color: var(--blue);
        font-size: 19px;
        font-weight: 800;
    }

    .admin-stat-card p {
        margin: 12px 0 3px;
        color: var(--muted);
        font-size: 12px;
        font-weight: 600;
    }

    .admin-stat-card h2 {
        margin: 0;
        color: var(--navy);
        font-size: 28px;
    }

    .admin-menu-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .admin-menu-card {
        display: flex;
        align-items: flex-start;
        gap: 15px;
        min-height: 125px;
        padding: 20px;
        background: white;
        border: 1px solid var(--border);
        border-radius: 14px;
        box-shadow: var(--shadow);
        transition: .2s ease;
    }

    .admin-menu-card:hover {
        transform: translateY(-3px);
        border-color: #b9d5f1;
        box-shadow: 0 12px 28px #142d4e12;
    }

    .admin-menu-icon {
        display: grid;
        place-items: center;
        flex: 0 0 45px;
        width: 45px;
        height: 45px;
        background: var(--blue-soft);
        color: var(--blue);
        border-radius: 12px;
        font-size: 20px;
    }

    .admin-menu-card h3 {
        margin: 2px 0 5px;
        font-size: 14px;
    }

    .admin-menu-card p {
        margin: 0;
        color: var(--muted);
        font-size: 12px;
        line-height: 1.6;
    }

    .admin-menu-arrow {
        margin-left: auto;
        color: var(--blue);
        font-size: 19px;
    }

    .admin-report-link {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-top: 22px;
        padding: 20px 22px;
        background: #eaf4fc;
        border: 1px solid #d5e8f9;
        border-radius: 13px;
    }

    .admin-report-link h3 {
        margin: 0 0 4px;
        font-size: 15px;
    }

    .admin-report-link p {
        margin: 0;
        font-size: 12px;
    }

    @media(max-width: 600px) {
        .admin-welcome {
            padding: 23px 19px;
        }

        .admin-welcome h1 {
            font-size: 22px;
        }

        .admin-menu-grid {
            grid-template-columns: 1fr;
        }

        .admin-report-link {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>

{{-- Sambutan --}}
<div class="admin-welcome">
    <span class="welcome-label">ADMINISTRATOR PANEL</span>

    <h1>Selamat datang, {{ auth()->user()->name }}!</h1>

    <p>
        Kelola sistem konsultasi dokter, pantau aktivitas reservasi,
        dan pastikan seluruh layanan berjalan dengan baik.
    </p>
</div>

{{-- Statistik --}}
<div class="section-heading">
    <div>
        <h2>Ringkasan Sistem</h2>
        <p>Informasi keseluruhan aktivitas HealthConsult.</p>
    </div>
</div>

<div class="stats">

    <div class="admin-stat-card">
        <div class="admin-stat-top">
            <div class="admin-stat-icon">♙</div>
        </div>
        <p>Total Pengguna</p>
        <h2>{{ number_format($userCount) }}</h2>
    </div>

    <div class="admin-stat-card">
        <div class="admin-stat-top">
            <div class="admin-stat-icon">✚</div>
        </div>
        <p>Total Dokter</p>
        <h2>{{ number_format($doctorCount) }}</h2>
    </div>

    <div class="admin-stat-card">
        <div class="admin-stat-top">
            <div class="admin-stat-icon">♧</div>
        </div>
        <p>Total Pasien</p>
        <h2>{{ number_format($patientCount) }}</h2>
    </div>

    <div class="admin-stat-card">
        <div class="admin-stat-top">
            <div class="admin-stat-icon">▤</div>
        </div>
        <p>Total Reservasi</p>
        <h2>{{ number_format($appointmentCount) }}</h2>
    </div>

</div>

{{-- Menu pengelolaan --}}
<div class="section-heading">
    <div>
        <h2>Pengelolaan Sistem</h2>
        <p>Pilih bagian yang ingin kamu kelola.</p>
    </div>
</div>

<div class="admin-menu-grid">

    <a href="{{ route('admin.specialties.index') }}"
        class="admin-menu-card">

        <div class="admin-menu-icon">✚</div>

        <div>
            <h3>Spesialisasi Dokter</h3>
            <p>Tambah, ubah, dan kelola kategori spesialisasi dokter.</p>
        </div>

        <span class="admin-menu-arrow">›</span>
    </a>

    <a href="{{ route('admin.doctors.index') }}"
        class="admin-menu-card">

        <div class="admin-menu-icon">♙</div>

        <div>
            <h3>Data Dokter</h3>
            <p>Kelola informasi akun dan profil dokter.</p>
        </div>

        <span class="admin-menu-arrow">›</span>
    </a>

    <a href="{{ route('admin.schedules.index') }}"
        class="admin-menu-card">

        <div class="admin-menu-icon">▦</div>

        <div>
            <h3>Jadwal Praktik</h3>
            <p>Atur jadwal konsultasi dan ketersediaan dokter.</p>
        </div>

        <span class="admin-menu-arrow">›</span>
    </a>

    <a href="{{ route('admin.appointments.index') }}"
        class="admin-menu-card">

        <div class="admin-menu-icon">▤</div>

        <div>
            <h3>Reservasi</h3>
            <p>Periksa, konfirmasi, dan tolak permintaan reservasi.</p>
        </div>

        <span class="admin-menu-arrow">›</span>
    </a>

</div>

{{-- Akses laporan --}}
<div class="admin-report-link">

    <div>
        <h3>Laporan Aktivitas Konsultasi</h3>
        <p>Lihat ringkasan reservasi dan rekapitulasi aktivitas dokter.</p>
    </div>

    <a href="{{ route('admin.reports.index') }}" class="button">
        Buka Laporan →
    </a>

</div>

@endsection

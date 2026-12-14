@extends('layouts.app')

@section('title', 'Laporan Reservasi')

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

<div class="card">
    <h1>Laporan Reservasi</h1>
    <p>
        Ringkasan dan rekapitulasi aktivitas reservasi konsultasi dokter.
    </p>

    <a href="{{ route('admin.dashboard') }}" class="button">
        Kembali ke Dashboard
    </a>
</div>

{{-- Filter periode --}}
<div class="card">
    <h2>Filter Periode Laporan</h2>

    <form method="GET" action="{{ route('admin.reports.index') }}">

        <div style="
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        ">
            <div>
                <label for="start_date">Tanggal Mulai</label>
                <input
                    type="date"
                    id="start_date"
                    name="start_date"
                    value="{{ $startDate }}"
                >
            </div>

            <div>
                <label for="end_date">Tanggal Akhir</label>
                <input
                    type="date"
                    id="end_date"
                    name="end_date"
                    value="{{ $endDate }}"
                >
            </div>
        </div>

        <button type="submit">Terapkan Filter</button>

        <a href="{{ route('admin.reports.index') }}" class="button">
            Reset Filter
        </a>
    </form>
</div>

{{-- Ringkasan statistik --}}
<div class="card">
    <h2>Ringkasan Reservasi</h2>

    <div class="stats">

        <div class="card stat">
            <p>Total Reservasi</p>
            <h2>{{ $summary['total'] }}</h2>
        </div>

        <div class="card stat">
            <p>Menunggu</p>
            <h2>{{ $summary['pending'] }}</h2>
        </div>

        <div class="card stat">
            <p>Dikonfirmasi</p>
            <h2>{{ $summary['confirmed'] }}</h2>
        </div>

        <div class="card stat">
            <p>Ditolak</p>
            <h2>{{ $summary['rejected'] }}</h2>
        </div>

        <div class="card stat">
            <p>Dibatalkan</p>
            <h2>{{ $summary['cancelled'] }}</h2>
        </div>

        <div class="card stat">
            <p>Selesai</p>
            <h2>{{ $summary['completed'] }}</h2>
        </div>

    </div>
</div>

{{-- Rekap dokter --}}
<div class="card">
    <h2>Rekapitulasi Reservasi Dokter</h2>

    <div style="overflow-x: auto;">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Dokter</th>
                    <th>Spesialisasi</th>
                    <th>Total Reservasi</th>
                    <th>Konsultasi Selesai</th>
                </tr>
            </thead>

            <tbody>
                @forelse($doctorSummary as $doctor)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $doctor->doctor_name }}</td>

                        <td>
                            {{ $doctor->specialty_name ?? '-' }}
                        </td>

                        <td>{{ $doctor->total_appointments }}</td>

                        <td>{{ $doctor->completed_appointments }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            Belum ada data dokter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Detail reservasi --}}
<div class="card">
    <h2>Detail Reservasi</h2>

    <div style="overflow-x: auto;">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Kode Booking</th>
                    <th>Pasien</th>
                    <th>Dokter</th>
                    <th>Tanggal Konsultasi</th>
                    <th>Jam</th>
                    <th>Jenis</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($appointments as $appointment)
                    <tr>
                        <td>{{ $appointments->firstItem() + $loop->index }}</td>

                        <td>{{ $appointment->booking_code }}</td>

                        <td>
                            {{ $appointment->patient->user->name }}
                        </td>

                        <td>
                            {{ $appointment->schedule->doctor->user->name }}
                        </td>

                        <td>
                            {{ $appointment->schedule->schedule_date->format('d-m-Y') }}
                        </td>

                        <td>
                            {{ $appointment->schedule->start_time }}
                            -
                            {{ $appointment->schedule->end_time }}
                        </td>

                        <td>
                            {{ $appointment->schedule->consultation_type === 'online'
                                ? 'Online'
                                : 'Klinik' }}
                        </td>

                        <td>
                            {{ $statusLabels[$appointment->status] ?? ucfirst($appointment->status) }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8">
                            Tidak ada reservasi pada periode ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top: 20px;">
        {{ $appointments->links() }}
    </div>
</div>

@endsection

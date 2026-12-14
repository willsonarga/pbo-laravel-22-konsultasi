@extends('layouts.app')

@section('title', 'Reservasi Pasien')

@section('content')

<style>
    .portal-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 22px;
    }

    .portal-heading h1 {
        margin: 0 0 5px;
        font-size: 25px;
    }

    .portal-heading p {
        margin: 0;
        font-size: 13px;
    }

    .portal-table-card {
        padding: 22px;
        background: white;
        border: 1px solid var(--border);
        border-radius: 15px;
        box-shadow: var(--shadow);
    }

    .portal-table-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 17px;
    }

    .portal-table-header h2 {
        margin: 0;
        font-size: 17px;
    }

    .portal-count {
        padding: 5px 10px;
        border-radius: 20px;
        background: var(--blue-soft);
        color: var(--blue);
        font-size: 11px;
        font-weight: 800;
    }

    .portal-table-card table {
        min-width: 700px;
    }

    .portal-code {
        color: var(--navy);
        font-weight: 800;
    }

    .portal-patient-name {
        color: var(--text);
        font-weight: 700;
    }

    .portal-date {
        display: block;
        color: var(--text);
        font-weight: 600;
    }

    .portal-time {
        color: var(--muted);
        font-size: 11px;
    }

    .portal-detail-button {
        margin: 0;
        min-height: 33px;
        padding: 7px 12px;
        font-size: 11px;
    }

    .portal-empty {
        padding: 42px 15px;
        text-align: center;
        border: 1px dashed #cbd8e6;
        border-radius: 12px;
        background: #f9fbfe;
    }

    .portal-empty-icon {
        margin-bottom: 10px;
        color: var(--blue);
        font-size: 35px;
    }

    .portal-empty h3 {
        margin: 0 0 5px;
        font-size: 16px;
    }

    .portal-empty p {
        margin: 0;
        font-size: 12px;
    }

    @media(max-width: 600px) {
        .portal-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .portal-table-card {
            padding: 16px;
        }
    }
</style>

<div class="portal-heading">
    <div>
        <h1>Reservasi Pasien</h1>
        <p>Periksa jadwal dan kelola konsultasi pasien yang ditangani.</p>
    </div>

    <a href="{{ route('doctor.dashboard') }}"
        class="button button-secondary">
        ← Dashboard
    </a>
</div>

<div class="portal-table-card">

    <div class="portal-table-header">
        <h2>Daftar Reservasi</h2>

        <span class="portal-count">
            {{ $appointments->total() }} reservasi
        </span>
    </div>

    @if($appointments->isEmpty())

    <div class="portal-empty">
        <div class="portal-empty-icon">▤</div>
        <h3>Belum Ada Reservasi</h3>
        <p>Reservasi pasien yang ditujukan kepada kamu akan muncul di sini.</p>
    </div>

    @else

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Kode Booking</th>
                    <th>Pasien</th>
                    <th>Tanggal Konsultasi</th>
                    <th>Waktu</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($appointments as $appointment)
                <tr>
                    <td>
                        <span class="portal-code">
                            {{ $appointment->booking_code }}
                        </span>
                    </td>

                    <td>
                        <span class="portal-patient-name">
                            {{ $appointment->patient->user->name }}
                        </span>
                    </td>

                    <td>
                        <span class="portal-date">
                            {{ $appointment->schedule->schedule_date->format('d-m-Y') }}
                        </span>
                    </td>

                    <td>
                        <span class="portal-time">
                            {{ substr($appointment->schedule->start_time, 0, 5) }}
                            -
                            {{ substr($appointment->schedule->end_time, 0, 5) }}
                        </span>
                    </td>

                    <td>
                        <span class="badge badge-{{ $appointment->status }}">
                            {{ [
                                        'pending' => 'Menunggu',
                                        'confirmed' => 'Dikonfirmasi',
                                        'rejected' => 'Ditolak',
                                        'cancelled' => 'Dibatalkan',
                                        'completed' => 'Selesai',
                                    ][$appointment->status] ?? ucfirst($appointment->status) }}
                        </span>
                    </td>

                    <td>
                        <a
                            href="{{ route('doctor.appointments.show', $appointment) }}"
                            class="button portal-detail-button">
                            Detail →
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div style="margin-top: 18px;">
        {{ $appointments->links() }}
    </div>

    @endif

</div>

@endsection

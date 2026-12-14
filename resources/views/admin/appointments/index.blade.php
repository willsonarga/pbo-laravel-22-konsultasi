@extends('layouts.app')

@section('title', 'Manajemen Reservasi')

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
    .reservation-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 22px;
    }

    .reservation-heading h1 {
        margin: 0 0 5px;
        font-size: 25px;
    }

    .reservation-heading p {
        margin: 0;
        font-size: 13px;
    }

    .reservation-card {
        padding: 22px;
        background: white;
        border: 1px solid var(--border);
        border-radius: 15px;
        box-shadow: var(--shadow);
    }

    .reservation-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 18px;
    }

    .reservation-card-header h2 {
        margin: 0;
        font-size: 17px;
    }

    .reservation-count {
        padding: 5px 10px;
        border-radius: 20px;
        background: var(--blue-soft);
        color: var(--blue);
        font-size: 11px;
        font-weight: 800;
    }

    .reservation-table {
        min-width: 950px;
    }

    .reservation-code {
        color: var(--navy);
        font-weight: 800;
        font-size: 12px;
    }

    .reservation-person {
        color: var(--text);
        font-weight: 700;
    }

    .reservation-secondary {
        display: block;
        margin-top: 3px;
        color: var(--muted);
        font-size: 11px;
    }

    .reservation-date {
        color: var(--text);
        font-weight: 600;
    }

    .reservation-time {
        display: block;
        color: var(--muted);
        font-size: 11px;
    }

    .reservation-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 6px;
    }

    .reservation-actions form {
        margin: 0;
    }

    .reservation-actions button {
        min-height: 33px;
        margin: 0;
        padding: 7px 10px;
        font-size: 10px;
    }

    .reservation-confirm {
        background: #16845b;
    }

    .reservation-confirm:hover {
        background: #116b49;
    }

    .reservation-reject {
        background: #fff0f0;
        color: #bd3d3d;
    }

    .reservation-reject:hover {
        background: #ffe0e0;
        color: #a12828;
    }

    .reservation-no-action {
        color: var(--muted);
        font-size: 11px;
    }

    .reservation-summary-row td {
        padding: 13px 16px;
        background: #f5f8fc;
        color: #52647a;
        font-size: 12px;
        white-space: normal;
    }

    .reservation-summary-row strong {
        color: var(--navy);
    }

    .reservation-empty {
        padding: 45px 20px;
        border: 1px dashed #cbd8e6;
        border-radius: 12px;
        background: #f9fbfe;
        text-align: center;
    }

    .reservation-empty-icon {
        margin-bottom: 10px;
        color: var(--blue);
        font-size: 38px;
    }

    .reservation-empty h3 {
        margin: 0 0 5px;
        font-size: 17px;
    }

    .reservation-empty p {
        margin: 0;
        font-size: 12px;
    }

    @media(max-width: 600px) {
        .reservation-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .reservation-card {
            padding: 16px;
        }
    }
</style>

{{-- Judul halaman --}}
<div class="reservation-heading">

    <div>
        <h1>Manajemen Reservasi</h1>
        <p>
            Pantau permintaan konsultasi dan kelola konfirmasi reservasi pasien.
        </p>
    </div>

    <a
        href="{{ route('admin.dashboard') }}"
        class="button button-secondary">
        ← Dashboard
    </a>

</div>

{{-- Daftar reservasi --}}
<div class="reservation-card">

    <div class="reservation-card-header">

        <h2>Daftar Reservasi Pasien</h2>

        <span class="reservation-count">
            {{ $appointments->total() }} reservasi
        </span>

    </div>

    @if($appointments->isEmpty())

    <div class="reservation-empty">

        <div class="reservation-empty-icon">▤</div>

        <h3>Belum Ada Reservasi</h3>

        <p>
            Reservasi yang dibuat pasien akan muncul di halaman ini.
        </p>

    </div>

    @else

    <div class="table-responsive">

        <table class="reservation-table">

            <thead>
                <tr>
                    <th>Kode Booking</th>
                    <th>Pasien</th>
                    <th>Dokter</th>
                    <th>Tanggal dan Waktu</th>
                    <th>Jenis</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @foreach($appointments as $appointment)

                <tr>

                    <td>
                        <span class="reservation-code">
                            {{ $appointment->booking_code }}
                        </span>
                    </td>

                    <td>
                        <span class="reservation-person">
                            {{ $appointment->patient->user->name }}
                        </span>
                    </td>

                    <td>
                        <span class="reservation-person">
                            Dr. {{ $appointment->schedule->doctor->user->name }}
                        </span>

                        <span class="reservation-secondary">
                            {{ $appointment->schedule->doctor->specialty->name }}
                        </span>
                    </td>

                    <td>
                        <span class="reservation-date">
                            {{ $appointment->schedule->schedule_date->format('d-m-Y') }}
                        </span>

                        <span class="reservation-time">
                            {{ substr($appointment->schedule->start_time, 0, 5) }}
                            -
                            {{ substr($appointment->schedule->end_time, 0, 5) }}
                        </span>
                    </td>

                    <td>
                        {{ $appointment->schedule->consultation_type === 'online'
                                    ? 'Online'
                                    : 'Klinik' }}
                    </td>

                    <td>
                        <span class="badge badge-{{ $appointment->status }}">
                            {{ $statusLabels[$appointment->status] ?? ucfirst($appointment->status) }}
                        </span>
                    </td>

                    <td>

                        @if($appointment->status === 'pending')

                        <div class="reservation-actions">

                            {{-- Konfirmasi --}}
                            <form
                                action="{{ route('admin.appointments.status', $appointment) }}"
                                method="POST"
                                onsubmit="return confirm('Konfirmasi reservasi ini?')">
                                @csrf
                                @method('PATCH')

                                <input
                                    type="hidden"
                                    name="status"
                                    value="confirmed">

                                <button
                                    type="submit"
                                    class="reservation-confirm">
                                    ✓ Konfirmasi
                                </button>
                            </form>

                            {{-- Tolak --}}
                            <form
                                action="{{ route('admin.appointments.status', $appointment) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menolak reservasi ini?')">
                                @csrf
                                @method('PATCH')

                                <input
                                    type="hidden"
                                    name="status"
                                    value="rejected">

                                <button
                                    type="submit"
                                    class="reservation-reject">
                                    Tolak
                                </button>
                            </form>

                        </div>

                        @else

                        <span class="reservation-no-action">
                            Sudah diproses
                        </span>

                        @endif

                    </td>

                </tr>

                {{-- Ringkasan konsultasi --}}
                @if($appointment->consultationRecord)

                <tr class="reservation-summary-row">
                    <td colspan="7">

                        <strong>Ringkasan konsultasi:</strong>

                        {{ $appointment->consultationRecord->consultation_summary }}

                    </td>
                </tr>

                @endif

                @endforeach

            </tbody>

        </table>

    </div>

    <div style="margin-top: 20px;">
        {{ $appointments->links() }}
    </div>

    @endif

</div>

@endsection

@extends('layouts.app')

@section('title', 'Riwayat Reservasi')

@section('content')

<style>
    .history-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 23px;
    }

    .history-heading h1 {
        margin: 0 0 5px;
        font-size: 25px;
    }

    .history-heading p {
        margin: 0;
        font-size: 13px;
    }

    .history-card {
        padding: 21px;
        margin-bottom: 15px;
        background: white;
        border: 1px solid var(--border);
        border-radius: 14px;
        box-shadow: var(--shadow);
    }

    .history-card-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        padding-bottom: 15px;
        margin-bottom: 16px;
        border-bottom: 1px solid var(--border);
    }

    .history-code small {
        display: block;
        margin-bottom: 3px;
        color: var(--muted);
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .5px;
    }

    .history-code strong {
        color: var(--navy);
        font-size: 15px;
    }

    .history-doctor {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 17px;
    }

    .history-avatar {
        display: grid;
        place-items: center;
        flex: 0 0 43px;
        width: 43px;
        height: 43px;
        border-radius: 12px;
        background: var(--blue-soft);
        color: var(--blue);
        font-size: 19px;
        font-weight: 800;
    }

    .history-doctor h3 {
        margin: 0 0 3px;
        font-size: 14px;
    }

    .history-doctor p {
        margin: 0;
        color: var(--muted);
        font-size: 11px;
    }

    .history-info-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 11px;
    }

    .history-info {
        padding: 12px;
        border-radius: 9px;
        background: #f5f8fc;
    }

    .history-info small {
        display: block;
        margin-bottom: 4px;
        color: var(--muted);
        font-size: 10px;
    }

    .history-info strong {
        color: var(--navy);
        font-size: 12px;
    }

    .history-result {
        margin-top: 15px;
        padding: 14px;
        border: 1px solid #d5e8f9;
        border-radius: 10px;
        background: #eff6fc;
    }

    .history-result small {
        display: block;
        margin-bottom: 6px;
        color: #52647a;
        font-size: 11px;
        font-weight: 800;
    }

    .history-result p {
        margin: 0;
        color: var(--text);
        font-size: 12px;
        line-height: 1.7;
        white-space: pre-line;
    }

    .history-actions {
        display: flex;
        align-items: flex-end;
        gap: 10px;
        margin-top: 17px;
        padding-top: 15px;
        border-top: 1px solid var(--border);
    }

    .history-cancel-form {
        display: flex;
        flex: 1;
        align-items: flex-end;
        gap: 10px;
    }

    .history-cancel-field {
        flex: 1;
        min-width: 0;
    }

    .history-cancel-field label {
        margin: 0 0 6px;
        font-size: 11px;
    }

    .history-cancel-field input {
        min-height: 38px;
        font-size: 12px;
    }

    .history-cancel-form button {
        flex: 0 0 auto;
        margin: 0;
        min-height: 38px;
    }

    .history-empty {
        padding: 45px 20px;
        background: white;
        border: 1px dashed #cbd8e6;
        border-radius: 14px;
        text-align: center;
    }

    .history-empty-icon {
        margin-bottom: 10px;
        color: var(--blue);
        font-size: 38px;
    }

    .history-empty h3 {
        margin: 0 0 5px;
        font-size: 17px;
    }

    .history-empty p {
        margin: 0 0 12px;
        font-size: 12px;
    }

    .history-pagination {
        padding: 15px;
        margin-top: 18px;
        background: white;
        border: 1px solid var(--border);
        border-radius: 12px;
    }

    @media(max-width: 650px) {
        .history-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .history-info-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .history-cancel-form {
            align-items: stretch;
            flex-direction: column;
        }

        .history-cancel-form button {
            width: 100%;
        }
    }

    @media(max-width: 380px) {
        .history-info-grid {
            grid-template-columns: 1fr;
        }

        .history-card {
            padding: 16px;
        }
    }
</style>

<div class="history-heading">

    <div>
        <h1>Riwayat Reservasi</h1>
        <p>Pantau status dan informasi seluruh reservasi konsultasimu.</p>
    </div>

    <a
        href="{{ route('patient.schedules.index') }}"
        class="button">
        + Booking Konsultasi
    </a>

</div>

@if($appointments->isEmpty())

<div class="history-empty">

    <div class="history-empty-icon">▤</div>

    <h3>Belum Ada Riwayat Reservasi</h3>

    <p>
        Reservasi yang kamu buat akan ditampilkan di halaman ini.
        Mulai dengan mencari jadwal dokter yang tersedia.
    </p>

    <a
        href="{{ route('patient.schedules.index') }}"
        class="button">
        Cari Jadwal Dokter →
    </a>

</div>

@else

@foreach($appointments as $appointment)

<div class="history-card">

    {{-- Kode dan status --}}
    <div class="history-card-top">

        <div class="history-code">
            <small>Kode Booking</small>
            <strong>{{ $appointment->booking_code }}</strong>
        </div>

        <span class="badge badge-{{ $appointment->status }}">
            {{ [
                        'pending' => 'Menunggu',
                        'confirmed' => 'Dikonfirmasi',
                        'rejected' => 'Ditolak',
                        'cancelled' => 'Dibatalkan',
                        'completed' => 'Selesai',
                    ][$appointment->status] ?? ucfirst($appointment->status) }}
        </span>

    </div>

    {{-- Identitas dokter --}}
    <div class="history-doctor">

        <div class="history-avatar">
            {{ strtoupper(substr($appointment->schedule->doctor->user->name, 0, 1)) }}
        </div>

        <div>
            <h3>
                Dr. {{ $appointment->schedule->doctor->user->name }}
            </h3>

            <p>
                {{ $appointment->schedule->doctor->specialty->name }}
            </p>
        </div>

    </div>

    {{-- Informasi jadwal --}}
    <div class="history-info-grid">

        <div class="history-info">
            <small>Tanggal Konsultasi</small>

            <strong>
                {{ $appointment->schedule->schedule_date->format('d-m-Y') }}
            </strong>
        </div>

        <div class="history-info">
            <small>Waktu</small>

            <strong>
                {{ substr($appointment->schedule->start_time, 0, 5) }}
                -
                {{ substr($appointment->schedule->end_time, 0, 5) }}
            </strong>
        </div>

        <div class="history-info">
            <small>Jenis Konsultasi</small>

            <strong>
                {{ $appointment->schedule->consultation_type === 'online'
                            ? 'Online'
                            : 'Klinik' }}
            </strong>
        </div>

    </div>

    {{-- Hasil konsultasi --}}
    @if($appointment->consultationRecord)

    <div class="history-result">

        <small>Ringkasan Konsultasi</small>

        <p>
            {{ $appointment->consultationRecord->consultation_summary }}
        </p>

        @if($appointment->consultationRecord->follow_up_date)
        <p style="margin-top:9px;">
            <strong>Tindak lanjut:</strong>
            {{ $appointment->consultationRecord->follow_up_date->format('d-m-Y') }}
        </p>
        @endif

    </div>

    @endif

    {{-- Pembatalan --}}
    @if(in_array($appointment->status, ['pending', 'confirmed']))

    <div class="history-actions">

        <form
            action="{{ route('patient.appointments.cancel', $appointment) }}"
            method="POST"
            class="history-cancel-form"
            onsubmit="return confirm('Yakin ingin membatalkan reservasi ini?')">
            @csrf
            @method('PATCH')

            <div class="history-cancel-field">
                <label for="reason-{{ $appointment->id }}">
                    Alasan Pembatalan (Opsional)
                </label>

                <input
                    id="reason-{{ $appointment->id }}"
                    type="text"
                    name="cancellation_reason"
                    maxlength="500"
                    placeholder="Tuliskan alasan pembatalan...">
            </div>

            <button type="submit" class="button-danger">
                Batalkan Reservasi
            </button>

        </form>

    </div>

    @endif

</div>

@endforeach

<div class="history-pagination">
    {{ $appointments->links() }}
</div>

@endif

@endsection

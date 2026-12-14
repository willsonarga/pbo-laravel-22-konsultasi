@extends('layouts.app')

@section('title', 'Detail Konsultasi')

@section('content')

<style>
    .detail-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 13px;
        margin-bottom: 22px;
    }

    .detail-heading h1 {
        margin: 0 0 5px;
        font-size: 25px;
    }

    .detail-heading p {
        margin: 0;
        font-size: 13px;
    }

    .detail-card {
        padding: 23px;
        margin-bottom: 19px;
        background: white;
        border: 1px solid var(--border);
        border-radius: 15px;
        box-shadow: var(--shadow);
    }

    .detail-card h2 {
        margin: 0 0 18px;
        font-size: 17px;
    }

    .detail-code {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        padding-bottom: 17px;
        margin-bottom: 18px;
        border-bottom: 1px solid var(--border);
    }

    .detail-code small {
        display: block;
        margin-bottom: 3px;
        color: var(--muted);
        font-size: 11px;
    }

    .detail-code strong {
        color: var(--navy);
        font-size: 16px;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 15px;
    }

    .detail-item {
        padding: 13px;
        border-radius: 10px;
        background: #f5f8fc;
    }

    .detail-item small {
        display: block;
        margin-bottom: 4px;
        color: var(--muted);
        font-size: 11px;
    }

    .detail-item strong {
        color: var(--navy);
        font-size: 13px;
    }

    .detail-complaint {
        margin-top: 17px;
        padding: 15px;
        border: 1px solid var(--border);
        border-radius: 10px;
        background: #fbfcfe;
    }

    .detail-complaint small {
        display: block;
        margin-bottom: 6px;
        color: var(--muted);
        font-size: 11px;
        font-weight: 700;
    }

    .detail-complaint p {
        margin: 0;
        color: var(--text);
        font-size: 13px;
        white-space: pre-line;
    }

    .consultation-form label {
        margin-top: 14px;
    }

    .consultation-form textarea {
        min-height: 105px;
    }

    .consultation-form .summary-textarea {
        min-height: 145px;
    }

    .detail-note {
        margin: 16px 0;
        padding: 12px 14px;
        border: 1px solid #d5e8f9;
        border-radius: 9px;
        background: #eff6fc;
        color: #52647a;
        font-size: 11px;
        line-height: 1.7;
    }

    .consultation-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
        margin-top: 17px;
    }

    .consultation-actions button,
    .consultation-actions .button {
        margin-top: 0;
    }

    .result-block {
        padding: 15px;
        margin-bottom: 12px;
        border-radius: 10px;
        background: #f5f8fc;
    }

    .result-block:last-child {
        margin-bottom: 0;
    }

    .result-block small {
        display: block;
        margin-bottom: 6px;
        color: var(--muted);
        font-size: 11px;
        font-weight: 800;
    }

    .result-block p {
        margin: 0;
        color: var(--text);
        font-size: 13px;
        white-space: pre-line;
    }

    .result-date {
        color: var(--navy);
        font-size: 13px;
        font-weight: 700;
    }

    .detail-information {
        padding: 15px;
        border: 1px solid #d5e8f9;
        border-radius: 10px;
        background: #eff6fc;
        color: #52647a;
        font-size: 12px;
        line-height: 1.7;
    }

    @media(max-width: 550px) {
        .detail-card {
            padding: 17px;
        }

        .detail-grid {
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .consultation-actions {
            flex-direction: column;
        }

        .consultation-actions button,
        .consultation-actions .button {
            width: 100%;
        }
    }
</style>

<div class="detail-heading">
    <div>
        <h1>Detail Reservasi</h1>
        <p>Informasi pasien dan dokumentasi konsultasi.</p>
    </div>

    <a href="{{ route('doctor.appointments.index') }}"
        class="button button-secondary">
        ← Kembali
    </a>
</div>

{{-- Informasi reservasi --}}
<div class="detail-card">

    <div class="detail-code">
        <div>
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

    <h2>Informasi Pasien dan Jadwal</h2>

    <div class="detail-grid">

        <div class="detail-item">
            <small>Nama Pasien</small>
            <strong>{{ $appointment->patient->user->name }}</strong>
        </div>

        <div class="detail-item">
            <small>Tanggal Konsultasi</small>
            <strong>
                {{ $appointment->schedule->schedule_date->format('d F Y') }}
            </strong>
        </div>

        <div class="detail-item">
            <small>Waktu Konsultasi</small>
            <strong>
                {{ substr($appointment->schedule->start_time, 0, 5) }}
                -
                {{ substr($appointment->schedule->end_time, 0, 5) }}
            </strong>
        </div>

        <div class="detail-item">
            <small>Jenis Konsultasi</small>
            <strong>
                {{ $appointment->schedule->consultation_type === 'online'
                    ? 'Online'
                    : 'Klinik' }}
            </strong>
        </div>

    </div>

    <div class="detail-complaint">
        <small>Keluhan atau Tujuan Konsultasi</small>

        <p>{{ $appointment->complaint ?? 'Tidak ada keluhan tertulis.' }}</p>
    </div>

</div>

{{-- Form catatan konsultasi --}}
@if($appointment->status === 'confirmed'
&& !$appointment->consultationRecord)

<div class="detail-card">

    <h2>Dokumentasi Konsultasi</h2>

    <p>
        Lengkapi catatan konsultasi setelah sesi konsultasi dilakukan.
    </p>

    <form
        action="{{ route('doctor.appointments.complete', $appointment) }}"
        method="POST"
        class="consultation-form">
        @csrf

        <label for="consultation_summary">
            Ringkasan Konsultasi <span style="color:var(--danger)">*</span>
        </label>

        <textarea
            class="summary-textarea"
            id="consultation_summary"
            name="consultation_summary"
            minlength="10"
            maxlength="10000"
            required
            placeholder="Masukkan ringkasan konsultasi...">{{ old('consultation_summary') }}</textarea>

        <label for="diagnosis">Diagnosis</label>

        <textarea
            id="diagnosis"
            name="diagnosis"
            maxlength="5000"
            placeholder="Masukkan diagnosis bila diperlukan...">{{ old('diagnosis') }}</textarea>

        <label for="recommendations">Rekomendasi</label>

        <textarea
            id="recommendations"
            name="recommendations"
            maxlength="5000"
            placeholder="Masukkan rekomendasi...">{{ old('recommendations') }}</textarea>

        <label for="follow_up_date">
            Tanggal Tindak Lanjut (Opsional)
        </label>

        <input
            id="follow_up_date"
            type="date"
            name="follow_up_date"
            value="{{ old('follow_up_date') }}"
            min="{{ now()->toDateString() }}">

        <div class="detail-note">
            Gunakan data simulasi untuk pengujian akademik.
            Pastikan catatan yang dimasukkan sesuai skenario demonstrasi.
        </div>

        <div class="consultation-actions">
            <button type="submit">
                Selesaikan Konsultasi →
            </button>

            <a
                href="{{ route('doctor.appointments.index') }}"
                class="button button-secondary">
                Batal
            </a>
        </div>

    </form>

</div>

@elseif($appointment->consultationRecord)

{{-- Hasil konsultasi --}}
<div class="detail-card">

    <h2>Hasil Konsultasi</h2>

    <div class="result-block">
        <small>Ringkasan Konsultasi</small>
        <p>{{ $appointment->consultationRecord->consultation_summary }}</p>
    </div>

    <div class="result-block">
        <small>Diagnosis</small>
        <p>{{ $appointment->consultationRecord->diagnosis ?? '-' }}</p>
    </div>

    <div class="result-block">
        <small>Rekomendasi</small>
        <p>{{ $appointment->consultationRecord->recommendations ?? '-' }}</p>
    </div>

    <div class="result-block">
        <small>Tanggal Tindak Lanjut</small>

        <p class="result-date">
            {{ $appointment->consultationRecord->follow_up_date?->format('d-m-Y') ?? '-' }}
        </p>
    </div>

</div>

@else

<div class="detail-card">
    <div class="detail-information">
        Reservasi ini belum dapat diselesaikan.
        Reservasi harus dikonfirmasi oleh admin terlebih dahulu.
    </div>
</div>

@endif

@endsection

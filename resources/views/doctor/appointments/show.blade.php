@extends('layouts.app')

@section('title', 'Detail Konsultasi')

@section('content')

<div class="card">

    <h1>Detail Reservasi</h1>

    <p>
        <strong>Kode Booking:</strong>
        {{ $appointment->booking_code }}
    </p>

    <p>
        <strong>Nama Pasien:</strong>
        {{ $appointment->patient->user->name }}
    </p>

    <p>
        <strong>Tanggal Praktik:</strong>
        {{ $appointment->schedule->schedule_date->format('d-m-Y') }}
    </p>

    <p>
        <strong>Waktu:</strong>
        {{ substr($appointment->schedule->start_time, 0, 5) }}
        -
        {{ substr($appointment->schedule->end_time, 0, 5) }}
    </p>

    <p>
        <strong>Keluhan:</strong>
        {{ $appointment->complaint ?? 'Tidak ada keluhan tertulis.' }}
    </p>

    <p>
        <strong>Status:</strong>
        {{ ucfirst($appointment->status) }}
    </p>

</div>

@if($appointment->status === 'confirmed'
    && !$appointment->consultationRecord)

    <div class="card">

        <h2>Catatan Konsultasi</h2>

        <p>Masukkan catatan untuk konsultasi yang telah dilakukan.</p>

        <form
            action="{{ route('doctor.appointments.complete', $appointment) }}"
            method="POST"
        >
            @csrf

            <label>Ringkasan Konsultasi</label>

            <textarea
                name="consultation_summary"
                rows="5"
                maxlength="10000"
                required
                style="width:100%; padding:12px; border:1px solid #d4dce5; border-radius:8px"
            >{{ old('consultation_summary') }}</textarea>

            <label>Diagnosis</label>

            <textarea
                name="diagnosis"
                rows="3"
                maxlength="5000"
                style="width:100%; padding:12px; border:1px solid #d4dce5; border-radius:8px"
            >{{ old('diagnosis') }}</textarea>

            <label>Rekomendasi</label>

            <textarea
                name="recommendations"
                rows="3"
                maxlength="5000"
                style="width:100%; padding:12px; border:1px solid #d4dce5; border-radius:8px"
            >{{ old('recommendations') }}</textarea>

            <label>Tanggal Tindak Lanjut (Opsional)</label>

            <input
                type="date"
                name="follow_up_date"
                value="{{ old('follow_up_date') }}"
                min="{{ now()->toDateString() }}"
            >

            <button type="submit">
                Selesaikan Konsultasi
            </button>

        </form>

    </div>

@elseif($appointment->consultationRecord)

    <div class="card">

        <h2>Hasil Konsultasi</h2>

        <p>
            <strong>Ringkasan:</strong><br>
            {{ $appointment->consultationRecord->consultation_summary }}
        </p>

        <p>
            <strong>Diagnosis:</strong><br>
            {{ $appointment->consultationRecord->diagnosis ?? '-' }}
        </p>

        <p>
            <strong>Rekomendasi:</strong><br>
            {{ $appointment->consultationRecord->recommendations ?? '-' }}
        </p>

        <p>
            <strong>Tindak Lanjut:</strong>
            {{ $appointment->consultationRecord->follow_up_date?->format('d-m-Y') ?? '-' }}
        </p>

    </div>

@else

    <div class="card">
        <p>Reservasi harus dikonfirmasi Admin sebelum konsultasi dapat diselesaikan.</p>
    </div>

@endif

<div class="card">
    <a href="{{ route('doctor.appointments.index') }}">
        ← Kembali ke Daftar Reservasi
    </a>
</div>

@endsection

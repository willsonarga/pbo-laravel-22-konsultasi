@extends('layouts.app')

@section('title', 'Booking Konsultasi')

@section('content')

<div class="card">
    <h1>Konfirmasi Booking</h1>

    <h2>Dr. {{ $schedule->doctor->user->name }}</h2>

    <p>
        <strong>Spesialisasi:</strong>
        {{ $schedule->doctor->specialty->name }}
    </p>

    <p>
        <strong>Tanggal:</strong>
        {{ $schedule->schedule_date->format('d F Y') }}
    </p>

    <p>
        <strong>Waktu:</strong>
        {{ substr($schedule->start_time, 0, 5) }}
        -
        {{ substr($schedule->end_time, 0, 5) }}
    </p>

    <p>
        <strong>Jenis Konsultasi:</strong>
        {{ $schedule->consultation_type === 'online' ? 'Online' : 'Klinik' }}
    </p>

    <p>
        <strong>Biaya Konsultasi:</strong>
        Rp {{ number_format($schedule->doctor->consultation_fee, 0, ',', '.') }}
    </p>

    <hr>

    <form
        action="{{ route('patient.schedules.store', $schedule) }}"
        method="POST"
    >
        @csrf

        <label>Keluhan atau Alasan Konsultasi</label>

        <textarea
            name="complaint"
            rows="5"
            maxlength="2000"
            placeholder="Tuliskan keluhan atau tujuan konsultasi..."
            style="width:100%; padding:12px; border:1px solid #d4dce5; border-radius:8px"
        >{{ old('complaint') }}</textarea>

        <p style="font-size:13px; color:#687789">
            Gunakan data simulasi selama pengujian. Jangan masukkan informasi kesehatan pribadi.
        </p>

        <button type="submit">
            Konfirmasi Booking
        </button>

        <a
            href="{{ route('patient.schedules.index') }}"
            class="button"
            style="background:#687789"
        >
            Kembali
        </a>
    </form>
</div>

@endsection

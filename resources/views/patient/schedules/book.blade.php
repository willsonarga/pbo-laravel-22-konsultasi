@extends('layouts.app')

@section('title', 'Booking Konsultasi')

@section('content')

<style>
    .booking-heading {
        margin-bottom: 22px;
    }

    .booking-heading h1 {
        margin: 0 0 5px;
        font-size: 25px;
    }

    .booking-heading p {
        margin: 0;
        font-size: 13px;
    }

    .booking-layout {
        display: grid;
        grid-template-columns: 1fr 0.85fr;
        gap: 19px;
        align-items: start;
    }

    .booking-card {
        padding: 23px;
        background: white;
        border: 1px solid var(--border);
        border-radius: 15px;
        box-shadow: var(--shadow);
    }

    .booking-card h2 {
        margin: 0 0 18px;
        font-size: 17px;
    }

    .booking-doctor {
        display: flex;
        align-items: center;
        gap: 13px;
        padding-bottom: 19px;
        margin-bottom: 19px;
        border-bottom: 1px solid var(--border);
    }

    .booking-doctor-avatar {
        display: grid;
        place-items: center;
        flex: 0 0 52px;
        width: 52px;
        height: 52px;
        border-radius: 14px;
        background: var(--blue-soft);
        color: var(--blue);
        font-size: 23px;
        font-weight: 800;
    }

    .booking-doctor h3 {
        margin: 0 0 4px;
        font-size: 16px;
    }

    .booking-doctor p {
        margin: 0;
        font-size: 12px;
    }

    .booking-detail-list {
        display: grid;
        gap: 15px;
    }

    .booking-detail {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 15px;
        font-size: 13px;
    }

    .booking-detail span {
        color: var(--muted);
    }

    .booking-detail strong {
        color: var(--navy);
        text-align: right;
    }

    .booking-type {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        background: var(--blue-soft);
        color: var(--blue);
        font-size: 10px;
        font-weight: 800;
    }

    .booking-fee {
        margin-top: 21px;
        padding: 17px;
        border-radius: 11px;
        background: #eaf4fc;
    }

    .booking-fee small {
        display: block;
        color: #52647a;
        font-size: 11px;
    }

    .booking-fee strong {
        display: block;
        margin-top: 3px;
        color: var(--navy);
        font-size: 23px;
    }

    .booking-form textarea {
        min-height: 150px;
    }

    .booking-note {
        margin: 15px 0;
        padding: 12px 14px;
        border: 1px solid #d5e8f9;
        border-radius: 9px;
        background: #eff6fc;
        color: #52647a;
        font-size: 11px;
        line-height: 1.7;
    }

    .booking-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
    }

    .booking-actions button,
    .booking-actions .button {
        margin-top: 0;
    }

    .booking-actions button {
        flex: 1;
    }

    @media(max-width: 750px) {
        .booking-layout {
            grid-template-columns: 1fr;
        }
    }

    @media(max-width: 420px) {
        .booking-card {
            padding: 18px;
        }

        .booking-actions {
            flex-direction: column;
        }

        .booking-actions button,
        .booking-actions .button {
            width: 100%;
        }
    }
</style>

{{-- Judul --}}
<div class="booking-heading">
    <h1>Konfirmasi Booking</h1>
    <p>Periksa informasi jadwal sebelum mengirim permintaan reservasi.</p>
</div>

<div class="booking-layout">

    {{-- Ringkasan jadwal --}}
    <div class="booking-card">

        <h2>Informasi Dokter dan Jadwal</h2>

        <div class="booking-doctor">

            <div class="booking-doctor-avatar">
                {{ strtoupper(substr($schedule->doctor->user->name, 0, 1)) }}
            </div>

            <div>
                <h3>Dr. {{ $schedule->doctor->user->name }}</h3>
                <p>{{ $schedule->doctor->specialty->name }}</p>
            </div>

        </div>

        <div class="booking-detail-list">

            <div class="booking-detail">
                <span>Tanggal konsultasi</span>
                <strong>
                    {{ $schedule->schedule_date->format('d F Y') }}
                </strong>
            </div>

            <div class="booking-detail">
                <span>Waktu konsultasi</span>
                <strong>
                    {{ substr($schedule->start_time, 0, 5) }}
                    -
                    {{ substr($schedule->end_time, 0, 5) }}
                </strong>
            </div>

            <div class="booking-detail">
                <span>Jenis konsultasi</span>
                <strong>
                    <span class="booking-type">
                        {{ $schedule->consultation_type === 'online'
                            ? 'Online'
                            : 'Klinik' }}
                    </span>
                </strong>
            </div>

            <div class="booking-detail">
                <span>Nomor lisensi dokter</span>
                <strong>{{ $schedule->doctor->license_number }}</strong>
            </div>

        </div>

        <div class="booking-fee">
            <small>Biaya konsultasi</small>

            <strong>
                Rp {{ number_format(
                    $schedule->doctor->consultation_fee,
                    0,
                    ',',
                    '.'
                ) }}
            </strong>
        </div>

    </div>

    {{-- Formulir booking --}}
    <div class="booking-card">

        <h2>Informasi Reservasi</h2>

        <form
            action="{{ route('patient.schedules.store', $schedule) }}"
            method="POST"
            class="booking-form">
            @csrf

            <label for="complaint">
                Keluhan atau Tujuan Konsultasi
            </label>

            <textarea
                id="complaint"
                name="complaint"
                maxlength="2000"
                placeholder="Tuliskan tujuan konsultasi...">{{ old('complaint') }}</textarea>

            <div class="booking-note">
                <strong>Catatan pengujian:</strong>
                Gunakan data simulasi selama pengembangan dan demonstrasi.
                Jangan masukkan identitas atau informasi kesehatan pribadi.
            </div>

            <div class="booking-actions">

                <button type="submit">
                    Konfirmasi Booking →
                </button>

                <a
                    href="{{ route('patient.schedules.index') }}"
                    class="button button-secondary">
                    Kembali
                </a>

            </div>

        </form>

    </div>

</div>

@endsection

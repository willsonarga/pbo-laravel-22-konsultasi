@extends('layouts.app')

@section('title', 'Cari Jadwal Dokter')

@section('content')

<div class="card">
    <h1>Cari Jadwal Dokter</h1>
    <p>Pilih dokter dan jadwal konsultasi yang tersedia.</p>

    <a href="{{ route('patient.appointments.index') }}" class="button">
        Riwayat Booking
    </a>
</div>

@if($schedules->isEmpty())
    <div class="card">
        <h3>Belum Ada Jadwal Tersedia</h3>
        <p>Silakan periksa kembali nanti.</p>
    </div>
@else

    <div class="stats">
        @foreach($schedules as $schedule)
            <div class="card">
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
                    <strong>Jenis:</strong>
                    {{ $schedule->consultation_type === 'online'
                        ? 'Online'
                        : 'Klinik' }}
                </p>

                <p>
                    <strong>Biaya:</strong>
                    Rp {{ number_format($schedule->doctor->consultation_fee, 0, ',', '.') }}
                </p>

                <p>
                    <span class="badge">
                        Tersedia
                    </span>
                </p>

                <a
                    href="{{ route('patient.schedules.book', $schedule) }}"
                    class="button"
                >
                    Booking Sekarang
                </a>
            </div>
        @endforeach
    </div>

    <div class="card">
        {{ $schedules->links() }}
    </div>

@endif

@endsection

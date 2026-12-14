@extends('layouts.app')

@section('title', 'Reservasi Pasien')

@section('content')

<div class="card">
    <h1>Reservasi Pasien</h1>

    <p>Daftar reservasi yang ditangani oleh dokter.</p>

    <a href="{{ route('doctor.dashboard') }}" class="button">
        Kembali ke Dashboard
    </a>
</div>

<div class="card">

    @if($appointments->isEmpty())

        <p>Belum ada reservasi pasien.</p>

    @else

        <div style="overflow-x:auto">
            <table>
                <thead>
                    <tr>
                        <th>Kode Booking</th>
                        <th>Pasien</th>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($appointments as $appointment)

                        <tr>
                            <td>{{ $appointment->booking_code }}</td>

                            <td>{{ $appointment->patient->user->name }}</td>

                            <td>
                                {{ $appointment->schedule->schedule_date->format('d-m-Y') }}
                            </td>

                            <td>
                                {{ substr($appointment->schedule->start_time, 0, 5) }}
                                -
                                {{ substr($appointment->schedule->end_time, 0, 5) }}
                            </td>

                            <td>{{ ucfirst($appointment->status) }}</td>

                            <td>
                                <a
                                    href="{{ route('doctor.appointments.show', $appointment) }}"
                                >
                                    Detail
                                </a>
                            </td>
                        </tr>

                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $appointments->links() }}

    @endif

</div>

@endsection

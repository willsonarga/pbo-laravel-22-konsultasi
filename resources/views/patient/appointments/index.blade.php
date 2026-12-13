@extends('layouts.app')

@section('title', 'Riwayat Booking')

@section('content')

<div class="card">
    <h1>Riwayat Konsultasi</h1>
    <p>Daftar reservasi yang pernah kamu buat.</p>

    <a href="{{ route('patient.schedules.index') }}" class="button">
        + Booking Konsultasi Baru
    </a>
</div>

<div class="card">
    @if($appointments->isEmpty())
        <p>Belum ada riwayat reservasi.</p>
    @else
        <div style="overflow-x:auto">
            <table>
                <thead>
                    <tr>
                        <th>Kode Booking</th>
                        <th>Dokter</th>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                        <th>Jenis</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($appointments as $appointment)
                        <tr>
                            <td>{{ $appointment->booking_code }}</td>

                            <td>
                                Dr. {{ $appointment->schedule->doctor->user->name }}
                            </td>

                            <td>
                                {{ $appointment->schedule->schedule_date->format('d-m-Y') }}
                            </td>

                            <td>
                                {{ substr($appointment->schedule->start_time, 0, 5) }}
                                -
                                {{ substr($appointment->schedule->end_time, 0, 5) }}
                            </td>

                            <td>
                                {{ ucfirst($appointment->schedule->consultation_type) }}
                            </td>

                            <td>{{ ucfirst($appointment->status) }}</td>
                        </tr>

                        @if($appointment->consultationRecord)
                            <tr>
                                <td colspan="6">
                                    <strong>Ringkasan konsultasi:</strong>
                                    {{ $appointment->consultationRecord->consultation_summary }}
                                </td>
                            </tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $appointments->links() }}
    @endif
</div>

@endsection

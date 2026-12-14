@extends('layouts.app')

@section('title', 'Riwayat Booking')

@section('content')

<div class="card">
    <h1>Riwayat Konsultasi</h1>
    <p>Daftar reservasi yang pernah kamu buat.</p>

    <a
        href="{{ route('patient.schedules.index') }}"
        class="button"
    >
        + Booking Konsultasi Baru
    </a>
</div>

<div class="card">
    <h2>Daftar Reservasi</h2>

    @if($appointments->isEmpty())

        <p>Belum ada riwayat reservasi.</p>

    @else

        <div style="overflow-x:auto">
            <table>
                <thead>
                    <tr>
                        <th>Kode Booking</th>
                        <th>Dokter</th>
                        <th>Spesialisasi</th>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                        <th>Jenis</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($appointments as $appointment)

                        <tr>
                            <td>
                                {{ $appointment->booking_code }}
                            </td>

                            <td>
                                Dr. {{ $appointment->schedule->doctor->user->name }}
                            </td>

                            <td>
                                {{ $appointment->schedule->doctor->specialty->name }}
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

                            <td>
                                {{ ucfirst($appointment->status) }}
                            </td>

                            <td>
                                @if(in_array(
                                    $appointment->status,
                                    ['pending', 'confirmed']
                                ))

                                    <form
                                        action="{{ route('patient.appointments.cancel', $appointment) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin membatalkan reservasi?')"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <input
                                            type="text"
                                            name="cancellation_reason"
                                            maxlength="500"
                                            placeholder="Alasan pembatalan (opsional)"
                                        >

                                        <button
                                            type="submit"
                                            style="background:#dc3545"
                                        >
                                            Batalkan
                                        </button>
                                    </form>

                                @else

                                    <span>-</span>

                                @endif
                            </td>
                        </tr>

                        @if($appointment->consultationRecord)
                            <tr>
                                <td colspan="8">
                                    <strong>Ringkasan konsultasi:</strong>

                                    {{ $appointment->consultationRecord->consultation_summary }}
                                </td>
                            </tr>
                        @endif

                    @endforeach
                </tbody>
            </table>
        </div>

        <div style="margin-top:20px">
            {{ $appointments->links() }}
        </div>

    @endif
</div>

<div class="card">
    <a href="{{ route('patient.dashboard') }}">
        ← Kembali ke Dashboard
    </a>
</div>

@endsection

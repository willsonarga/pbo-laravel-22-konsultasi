@extends('layouts.app')

@section('title', 'Manajemen Reservasi')

@section('content')

<div class="card">
    <h1>Manajemen Reservasi</h1>
    <p>Kelola permintaan konsultasi pasien.</p>

    <a href="{{ route('admin.dashboard') }}" class="button">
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
                        <th>Dokter</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($appointments as $appointment)
                        <tr>
                            <td>{{ $appointment->booking_code }}</td>

                            <td>{{ $appointment->patient->user->name }}</td>

                            <td>{{ $appointment->schedule->doctor->user->name }}</td>

                            <td>
                                {{ $appointment->schedule->schedule_date->format('d-m-Y') }}
                            </td>

                            <td>
                                {{ ucfirst($appointment->status) }}
                            </td>

                            <td>
                                @if($appointment->status === 'pending')
                                    <form
                                        action="{{ route('admin.appointments.status', $appointment) }}"
                                        method="POST"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <input
                                            type="hidden"
                                            name="status"
                                            value="confirmed"
                                        >

                                        <button type="submit">
                                            Konfirmasi
                                        </button>
                                    </form>

                                    <form
                                        action="{{ route('admin.appointments.status', $appointment) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin menolak reservasi ini?')"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <input
                                            type="hidden"
                                            name="status"
                                            value="rejected"
                                        >

                                        <button
                                            type="submit"
                                            style="background:#dc3545"
                                        >
                                            Tolak
                                        </button>
                                    </form>
                                @else
                                    <span>Tidak ada tindakan</span>
                                @endif
                            </td>
                        </tr>

                        @if($appointment->consultationRecord)
                            <tr>
                                <td colspan="6">
                                    <strong>Ringkasan:</strong>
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

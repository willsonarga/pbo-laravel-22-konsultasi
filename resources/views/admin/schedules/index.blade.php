@extends('layouts.app')

@section('title', 'Jadwal Praktik Dokter')

@section('content')

<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap">
        <div>
            <h1>Jadwal Praktik Dokter</h1>
            <p>Kelola waktu konsultasi setiap dokter.</p>
        </div>

        <a href="{{ route('admin.schedules.create') }}" class="button">
            + Tambah Jadwal
        </a>
    </div>
</div>

<div class="card">
    <h2>Daftar Jadwal</h2>

    @if($schedules->isEmpty())
        <p>Belum ada jadwal praktik.</p>
    @else
        <div style="overflow-x:auto">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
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
                    @foreach($schedules as $index => $schedule)
                        <tr>
                            <td>{{ $schedules->firstItem() + $index }}</td>

                            <td>{{ $schedule->doctor->user->name }}</td>

                            <td>{{ $schedule->doctor->specialty->name }}</td>

                            <td>
                                {{ $schedule->schedule_date->format('d-m-Y') }}
                            </td>

                            <td>
                                {{ substr($schedule->start_time, 0, 5) }}
                                -
                                {{ substr($schedule->end_time, 0, 5) }}
                            </td>

                            <td>
                                {{ $schedule->consultation_type === 'online'
                                    ? 'Online'
                                    : 'Klinik' }}
                            </td>

                            <td>
                                {{ $schedule->is_available
                                    ? 'Tersedia'
                                    : 'Tidak tersedia' }}
                            </td>

                            <td>
                                <a href="{{ route('admin.schedules.edit', $schedule) }}">
                                    Edit
                                </a>

                                <form
                                    action="{{ route('admin.schedules.destroy', $schedule) }}"
                                    method="POST"
                                    style="display:inline"
                                    onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        style="background:#dc3545; padding:8px 12px; margin:4px"
                                    >
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div style="margin-top:20px">
            {{ $schedules->links() }}
        </div>
    @endif
</div>

<div class="card">
    <a href="{{ route('admin.dashboard') }}">← Kembali ke Dashboard</a>
</div>

@endsection

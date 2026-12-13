@extends('layouts.app')

@section('title', 'Data Dokter')

@section('content')

<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px">
        <div>
            <h1>Data Dokter</h1>
            <p>Kelola informasi dan akun dokter.</p>
        </div>

        <a href="{{ route('admin.doctors.create') }}" class="button">
            + Tambah Dokter
        </a>
    </div>
</div>

<div class="card">
    <h2>Daftar Dokter</h2>

    @if($doctors->isEmpty())
        <p>Belum ada data dokter.</p>
    @else
        <div style="overflow-x:auto">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Dokter</th>
                        <th>Email</th>
                        <th>Spesialisasi</th>
                        <th>Nomor Lisensi</th>
                        <th>Biaya Konsultasi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($doctors as $index => $doctor)
                        <tr>
                            <td>{{ $doctors->firstItem() + $index }}</td>

                            <td>{{ $doctor->user->name }}</td>

                            <td>{{ $doctor->user->email }}</td>

                            <td>{{ $doctor->specialty->name }}</td>

                            <td>{{ $doctor->license_number }}</td>

                            <td>
                                Rp {{ number_format($doctor->consultation_fee, 0, ',', '.') }}
                            </td>

                            <td>
                                {{ $doctor->is_active ? 'Aktif' : 'Nonaktif' }}
                            </td>

                            <td>
                                <a href="{{ route('admin.doctors.edit', $doctor) }}">
                                    Edit
                                </a>

                                <form
                                    action="{{ route('admin.doctors.destroy', $doctor) }}"
                                    method="POST"
                                    style="display:inline"
                                    onsubmit="return confirm('Yakin ingin menghapus dokter ini?')"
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
            {{ $doctors->links() }}
        </div>
    @endif
</div>

<div class="card">
    <a href="{{ route('admin.dashboard') }}">← Kembali ke Dashboard</a>
</div>

@endsection

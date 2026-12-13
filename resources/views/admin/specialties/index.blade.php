@extends('layouts.app')

@section('title', 'Data Spesialisasi')

@section('content')

<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap">
        <div>
            <h1>Data Spesialisasi</h1>
            <p>Kelola kategori spesialisasi dokter.</p>
        </div>

        <a href="{{ route('admin.specialties.create') }}" class="button">
            + Tambah Spesialisasi
        </a>
    </div>
</div>

<div class="card">
    <h2>Daftar Spesialisasi</h2>

    @if($specialties->isEmpty())
        <p>Belum ada data spesialisasi.</p>
    @else
        <div style="overflow-x:auto">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama</th>
                        <th>Deskripsi</th>
                        <th>Jumlah Dokter</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($specialties as $index => $specialty)
                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>{{ $specialty->name }}</td>

                            <td>{{ $specialty->description ?? '-' }}</td>

                            <td>{{ $specialty->doctors_count }}</td>

                            <td>
                                {{ $specialty->is_active ? 'Aktif' : 'Nonaktif' }}
                            </td>

                            <td>
                                <a href="{{ route('admin.specialties.edit', $specialty) }}">
                                    Edit
                                </a>

                                <form
                                    action="{{ route('admin.specialties.destroy', $specialty) }}"
                                    method="POST"
                                    style="display:inline"
                                    onsubmit="return confirm('Yakin ingin menghapus spesialisasi ini?')"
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
    @endif
</div>

<div class="card">
    <a href="{{ route('admin.dashboard') }}">← Kembali ke Dashboard</a>
</div>

@endsection

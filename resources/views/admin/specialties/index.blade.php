@extends('layouts.app')

@section('title', 'Data Spesialisasi')

@section('content')

<style>
    .specialty-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 22px;
    }

    .specialty-heading h1 {
        margin: 0 0 5px;
        font-size: 25px;
    }

    .specialty-heading p {
        margin: 0;
        font-size: 13px;
    }

    .specialty-panel {
        padding: 22px;
        background: white;
        border: 1px solid var(--border);
        border-radius: 15px;
        box-shadow: var(--shadow);
    }

    .specialty-panel-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 18px;
    }

    .specialty-panel-header h2 {
        margin: 0;
        font-size: 17px;
    }

    .specialty-count {
        padding: 5px 10px;
        border-radius: 20px;
        background: var(--blue-soft);
        color: var(--blue);
        font-size: 11px;
        font-weight: 800;
    }

    .specialty-table {
        min-width: 700px;
    }

    .specialty-name {
        color: var(--navy);
        font-weight: 800;
    }

    .specialty-description {
        max-width: 300px;
        color: var(--muted);
        white-space: normal;
        line-height: 1.6;
    }

    .specialty-status {
        display: inline-flex;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 800;
    }

    .specialty-status-active {
        background: #e6f7ee;
        color: #16845b;
    }

    .specialty-status-inactive {
        background: #ffeded;
        color: #bd3d3d;
    }

    .specialty-actions {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .specialty-actions .button,
    .specialty-actions button {
        min-height: 33px;
        margin: 0;
        padding: 7px 11px;
        font-size: 11px;
    }

    .specialty-actions form {
        margin: 0;
    }

    .specialty-empty {
        padding: 42px 15px;
        border: 1px dashed #cbd8e6;
        border-radius: 12px;
        background: #f9fbfe;
        text-align: center;
    }

    .specialty-empty h3 {
        margin: 0 0 5px;
        font-size: 16px;
    }

    .specialty-empty p {
        margin: 0;
        font-size: 12px;
    }

    @media(max-width: 600px) {
        .specialty-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .specialty-panel {
            padding: 16px;
        }
    }
</style>

<div class="specialty-heading">
    <div>
        <h1>Spesialisasi Dokter</h1>
        <p>Kelola kategori dan informasi spesialisasi dokter.</p>
    </div>

    <a href="{{ route('admin.specialties.create') }}" class="button">
        + Tambah Spesialisasi
    </a>
</div>

<div class="specialty-panel">

    <div class="specialty-panel-header">
        <h2>Daftar Spesialisasi</h2>

        <span class="specialty-count">
            {{ $specialties->count() }} kategori
        </span>
    </div>

    @if($specialties->isEmpty())

    <div class="specialty-empty">
        <h3>Belum Ada Spesialisasi</h3>
        <p>Tambahkan kategori spesialisasi untuk mengelola data dokter.</p>
    </div>

    @else

    <div class="table-responsive">
        <table class="specialty-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Spesialisasi</th>
                    <th>Deskripsi</th>
                    <th>Jumlah Dokter</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($specialties as $specialty)
                <tr>
                    <td>{{ $loop->iteration }}</td>

                    <td>
                        <span class="specialty-name">
                            {{ $specialty->name }}
                        </span>
                    </td>

                    <td>
                        <div class="specialty-description">
                            {{ $specialty->description ?: 'Tidak ada deskripsi.' }}
                        </div>
                    </td>

                    <td>
                        <strong>{{ $specialty->doctors_count }}</strong>
                        dokter
                    </td>

                    <td>
                        @if($specialty->is_active)
                        <span class="specialty-status specialty-status-active">
                            Aktif
                        </span>
                        @else
                        <span class="specialty-status specialty-status-inactive">
                            Nonaktif
                        </span>
                        @endif
                    </td>

                    <td>
                        <div class="specialty-actions">

                            <a
                                href="{{ route('admin.specialties.edit', $specialty) }}"
                                class="button button-secondary">
                                Edit
                            </a>

                            <form
                                action="{{ route('admin.specialties.destroy', $specialty) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus spesialisasi ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="button-danger">
                                    Hapus
                                </button>
                            </form>

                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @endif

</div>

<div style="margin-top: 18px;">
    <a href="{{ route('admin.dashboard') }}" class="button button-secondary">
        Kembali ke Dashboard
    </a>
</div>

@endsection

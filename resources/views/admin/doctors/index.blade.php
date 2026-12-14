@extends('layouts.app')

@section('title', 'Data Dokter')

@section('content')

<style>
    .doctor-management-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 22px;
    }

    .doctor-management-heading h1 {
        margin: 0 0 5px;
        font-size: 25px;
    }

    .doctor-management-heading p {
        margin: 0;
        font-size: 13px;
    }

    .doctor-management-panel {
        padding: 22px;
        background: white;
        border: 1px solid var(--border);
        border-radius: 15px;
        box-shadow: var(--shadow);
    }

    .doctor-panel-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 18px;
    }

    .doctor-panel-header h2 {
        margin: 0;
        font-size: 17px;
    }

    .doctor-count {
        padding: 5px 10px;
        border-radius: 20px;
        background: var(--blue-soft);
        color: var(--blue);
        font-size: 11px;
        font-weight: 800;
    }

    .doctor-management-table {
        min-width: 1000px;
    }

    .doctor-name {
        color: var(--navy);
        font-weight: 800;
    }

    .doctor-email {
        display: block;
        margin-top: 3px;
        color: var(--muted);
        font-size: 11px;
    }

    .doctor-license {
        font-size: 12px;
        color: #52647a;
    }

    .doctor-specialty {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        background: #eef8f6;
        color: #168078;
        font-size: 10px;
        font-weight: 800;
    }

    .doctor-fee {
        color: var(--navy);
        font-size: 12px;
        font-weight: 800;
    }

    .doctor-active {
        display: inline-flex;
        padding: 5px 10px;
        border-radius: 20px;
        background: #e6f7ee;
        color: #16845b;
        font-size: 11px;
        font-weight: 800;
    }

    .doctor-inactive {
        display: inline-flex;
        padding: 5px 10px;
        border-radius: 20px;
        background: #ffeded;
        color: #bd3d3d;
        font-size: 11px;
        font-weight: 800;
    }

    .doctor-management-actions {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .doctor-management-actions form {
        margin: 0;
    }

    .doctor-management-actions .button,
    .doctor-management-actions button {
        min-height: 33px;
        margin: 0;
        padding: 7px 11px;
        font-size: 11px;
    }

    .doctor-empty {
        padding: 42px 15px;
        border: 1px dashed #cbd8e6;
        border-radius: 12px;
        background: #f9fbfe;
        text-align: center;
    }

    .doctor-empty h3 {
        margin: 0 0 5px;
        font-size: 16px;
    }

    .doctor-empty p {
        margin: 0;
        font-size: 12px;
    }

    @media(max-width: 600px) {
        .doctor-management-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .doctor-management-panel {
            padding: 16px;
        }
    }
</style>

<div class="doctor-management-heading">
    <div>
        <h1>Manajemen Dokter</h1>
        <p>Kelola akun, informasi profesional, dan status dokter.</p>
    </div>

    <a href="{{ route('admin.doctors.create') }}" class="button">
        + Tambah Dokter
    </a>
</div>

<div class="doctor-management-panel">

    <div class="doctor-panel-header">
        <h2>Daftar Dokter</h2>

        <span class="doctor-count">
            {{ $doctors->total() }} dokter
        </span>
    </div>

    @if($doctors->isEmpty())

    <div class="doctor-empty">
        <h3>Belum Ada Data Dokter</h3>
        <p>Tambahkan akun dokter untuk mulai mengelola layanan konsultasi.</p>
    </div>

    @else

    <div class="table-responsive">
        <table class="doctor-management-table">

            <thead>
                <tr>
                    <th>No.</th>
                    <th>Dokter</th>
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
                    <td>
                        {{ $doctors->firstItem() + $index }}
                    </td>

                    <td>
                        <span class="doctor-name">
                            Dr. {{ $doctor->user->name }}
                        </span>

                        <span class="doctor-email">
                            {{ $doctor->user->email }}
                        </span>
                    </td>

                    <td>
                        <span class="doctor-specialty">
                            {{ $doctor->specialty->name }}
                        </span>
                    </td>

                    <td>
                        <span class="doctor-license">
                            {{ $doctor->license_number }}
                        </span>
                    </td>

                    <td>
                        <span class="doctor-fee">
                            Rp {{ number_format(
                                        $doctor->consultation_fee,
                                        0,
                                        ',',
                                        '.'
                                    ) }}
                        </span>
                    </td>

                    <td>
                        @if($doctor->is_active)
                        <span class="doctor-active">
                            Aktif
                        </span>
                        @else
                        <span class="doctor-inactive">
                            Nonaktif
                        </span>
                        @endif
                    </td>

                    <td>
                        <div class="doctor-management-actions">

                            <a
                                href="{{ route('admin.doctors.edit', $doctor) }}"
                                class="button button-secondary">
                                Edit
                            </a>

                            <form
                                action="{{ route('admin.doctors.destroy', $doctor) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus dokter ini?')">
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="button-danger">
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

    <div style="margin-top:20px;">
        {{ $doctors->links() }}
    </div>

    @endif

</div>

<div style="margin-top:18px;">
    <a
        href="{{ route('admin.dashboard') }}"
        class="button button-secondary">
        &larr; Kembali ke Dashboard
    </a>
</div>

@endsection

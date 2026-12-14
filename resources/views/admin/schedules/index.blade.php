@extends('layouts.app')

@section('title', 'Jadwal Praktik Dokter')

@section('content')

<style>
    .schedule-management-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 22px;
    }

    .schedule-management-heading h1 {
        margin: 0 0 5px;
        font-size: 25px;
    }

    .schedule-management-heading p {
        margin: 0;
        font-size: 13px;
    }

    .schedule-management-panel {
        padding: 22px;
        background: white;
        border: 1px solid var(--border);
        border-radius: 15px;
        box-shadow: var(--shadow);
    }

    .schedule-panel-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 18px;
    }

    .schedule-panel-header h2 {
        margin: 0;
        font-size: 17px;
    }

    .schedule-count {
        padding: 5px 10px;
        border-radius: 20px;
        background: var(--blue-soft);
        color: var(--blue);
        font-size: 11px;
        font-weight: 800;
    }

    .schedule-management-table {
        min-width: 950px;
    }

    .schedule-doctor-name {
        color: var(--navy);
        font-weight: 800;
    }

    .schedule-specialty-label {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        background: #eef8f6;
        color: #168078;
        font-size: 10px;
        font-weight: 800;
    }

    .schedule-date-text {
        color: var(--text);
        font-weight: 700;
    }

    .schedule-time-text {
        display: block;
        margin-top: 3px;
        color: var(--muted);
        font-size: 11px;
    }

    .schedule-type {
        display: inline-flex;
        padding: 5px 9px;
        border-radius: 20px;
        background: var(--blue-soft);
        color: var(--blue);
        font-size: 10px;
        font-weight: 800;
    }

    .schedule-available {
        display: inline-flex;
        padding: 5px 9px;
        border-radius: 20px;
        background: #e6f7ee;
        color: #16845b;
        font-size: 10px;
        font-weight: 800;
    }

    .schedule-unavailable {
        display: inline-flex;
        padding: 5px 9px;
        border-radius: 20px;
        background: #fff2e5;
        color: #a65a13;
        font-size: 10px;
        font-weight: 800;
    }

    .schedule-management-actions {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .schedule-management-actions form {
        margin: 0;
    }

    .schedule-management-actions .button,
    .schedule-management-actions button {
        min-height: 33px;
        margin: 0;
        padding: 7px 11px;
        font-size: 11px;
    }

    .schedule-empty {
        padding: 42px 15px;
        border: 1px dashed #cbd8e6;
        border-radius: 12px;
        background: #f9fbfe;
        text-align: center;
    }

    .schedule-empty h3 {
        margin: 0 0 5px;
        font-size: 16px;
    }

    .schedule-empty p {
        margin: 0;
        font-size: 12px;
    }

    @media(max-width: 600px) {
        .schedule-management-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .schedule-management-panel {
            padding: 16px;
        }
    }
</style>

<div class="schedule-management-heading">

    <div>
        <h1>Jadwal Praktik Dokter</h1>
        <p>Kelola tanggal, waktu, dan jenis konsultasi setiap dokter.</p>
    </div>

    <a href="{{ route('admin.schedules.create') }}" class="button">
        + Tambah Jadwal
    </a>

</div>

<div class="schedule-management-panel">

    <div class="schedule-panel-header">
        <h2>Daftar Jadwal Praktik</h2>

        <span class="schedule-count">
            {{ $schedules->total() }} jadwal
        </span>
    </div>

    @if($schedules->isEmpty())

    <div class="schedule-empty">
        <h3>Belum Ada Jadwal Praktik</h3>
        <p>Tambahkan jadwal agar pasien dapat memilih waktu konsultasi.</p>
    </div>

    @else

    <div class="table-responsive">

        <table class="schedule-management-table">

            <thead>
                <tr>
                    <th>No.</th>
                    <th>Dokter</th>
                    <th>Spesialisasi</th>
                    <th>Tanggal dan Waktu</th>
                    <th>Jenis Konsultasi</th>
                    <th>Ketersediaan</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @foreach($schedules as $index => $schedule)

                <tr>

                    <td>
                        {{ $schedules->firstItem() + $index }}
                    </td>

                    <td>
                        <span class="schedule-doctor-name">
                            Dr. {{ $schedule->doctor->user->name }}
                        </span>
                    </td>

                    <td>
                        <span class="schedule-specialty-label">
                            {{ $schedule->doctor->specialty->name }}
                        </span>
                    </td>

                    <td>
                        <span class="schedule-date-text">
                            {{ $schedule->schedule_date->format('d-m-Y') }}
                        </span>

                        <span class="schedule-time-text">
                            {{ substr($schedule->start_time, 0, 5) }}
                            -
                            {{ substr($schedule->end_time, 0, 5) }}
                        </span>
                    </td>

                    <td>
                        <span class="schedule-type">
                            {{ $schedule->consultation_type === 'online'
                                        ? 'Online'
                                        : 'Klinik' }}
                        </span>
                    </td>

                    <td>
                        @if($schedule->is_available)
                        <span class="schedule-available">
                            Tersedia
                        </span>
                        @else
                        <span class="schedule-unavailable">
                            Tidak Tersedia
                        </span>
                        @endif
                    </td>

                    <td>
                        <div class="schedule-management-actions">

                            <a
                                href="{{ route('admin.schedules.edit', $schedule) }}"
                                class="button button-secondary">
                                Edit
                            </a>

                            <form
                                action="{{ route('admin.schedules.destroy', $schedule) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')">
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

    <div style="margin-top:20px;">
        {{ $schedules->links() }}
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

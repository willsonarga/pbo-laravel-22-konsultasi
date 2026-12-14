@extends('layouts.app')

@section('title', 'Cari Jadwal Dokter')

@section('content')

<style>
    .schedule-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 22px;
    }

    .schedule-heading h1 {
        margin: 0 0 5px;
        font-size: 25px;
    }

    .schedule-heading p {
        margin: 0;
        font-size: 13px;
    }

    .filter-card {
        padding: 22px;
        margin-bottom: 23px;
        background: white;
        border: 1px solid var(--border);
        border-radius: 14px;
        box-shadow: var(--shadow);
    }

    .filter-title {
        margin: 0 0 17px;
        font-size: 16px;
    }

    .schedule-filter-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 13px;
    }

    .schedule-filter-grid label {
        margin: 0 0 7px;
    }

    .schedule-filter-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
        margin-top: 17px;
    }

    .schedule-filter-actions button,
    .schedule-filter-actions .button {
        margin-top: 0;
    }

    .schedule-result-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin: 25px 0 15px;
    }

    .schedule-result-heading h2 {
        margin: 0;
        font-size: 18px;
    }

    .schedule-result-count {
        padding: 5px 10px;
        border-radius: 20px;
        background: var(--blue-soft);
        color: var(--blue);
        font-size: 11px;
        font-weight: 800;
    }

    .schedule-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 17px;
    }

    .schedule-card {
        display: flex;
        flex-direction: column;
        min-width: 0;
        padding: 20px;
        background: white;
        border: 1px solid var(--border);
        border-radius: 14px;
        box-shadow: var(--shadow);
        transition: transform .2s, border-color .2s;
    }

    .schedule-card:hover {
        transform: translateY(-3px);
        border-color: #b9d5f1;
    }

    .schedule-doctor {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 17px;
    }

    .schedule-doctor-avatar {
        display: grid;
        place-items: center;
        flex: 0 0 45px;
        width: 45px;
        height: 45px;
        border-radius: 13px;
        background: var(--blue-soft);
        color: var(--blue);
        font-size: 19px;
        font-weight: 800;
    }

    .schedule-doctor h3 {
        margin: 0 0 3px;
        font-size: 14px;
    }

    .schedule-doctor p {
        margin: 0;
        color: var(--muted);
        font-size: 11px;
    }

    .schedule-specialty {
        display: inline-block;
        width: fit-content;
        margin-bottom: 15px;
        padding: 5px 9px;
        border-radius: 20px;
        background: #eef8f6;
        color: #168078;
        font-size: 10px;
        font-weight: 800;
    }

    .schedule-info {
        display: grid;
        gap: 10px;
        margin-bottom: 17px;
    }

    .schedule-info-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 12px;
        font-size: 12px;
    }

    .schedule-info-row span {
        color: var(--muted);
    }

    .schedule-info-row strong {
        color: var(--text);
        text-align: right;
    }

    .schedule-fee {
        padding-top: 14px;
        margin-top: auto;
        border-top: 1px solid var(--border);
    }

    .schedule-fee small {
        display: block;
        color: var(--muted);
        font-size: 11px;
    }

    .schedule-fee strong {
        display: block;
        margin: 3px 0 13px;
        color: var(--navy);
        font-size: 20px;
        font-weight: 800;
    }

    .schedule-book-button {
        width: 100%;
        margin-top: 0;
    }

    .schedule-empty {
        padding: 45px 20px;
        background: white;
        border: 1px dashed #cbd8e6;
        border-radius: 14px;
        text-align: center;
    }

    .schedule-empty-icon {
        margin-bottom: 12px;
        color: var(--blue);
        font-size: 37px;
    }

    .schedule-empty h3 {
        margin: 0 0 6px;
        font-size: 17px;
    }

    .schedule-empty p {
        margin: 0 0 12px;
        font-size: 12px;
    }

    .schedule-pagination {
        margin-top: 23px;
        padding: 16px;
        background: white;
        border: 1px solid var(--border);
        border-radius: 12px;
    }

    @media(max-width: 1000px) {
        .schedule-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .schedule-filter-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media(max-width: 580px) {
        .schedule-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .schedule-grid,
        .schedule-filter-grid {
            grid-template-columns: 1fr;
        }

        .filter-card {
            padding: 17px;
        }

        .schedule-result-heading {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>

{{-- Header halaman --}}
<div class="schedule-heading">

    <div>
        <h1>Cari Jadwal Dokter</h1>
        <p>
            Temukan dokter sesuai kebutuhan dan pilih waktu konsultasi yang tersedia.
        </p>
    </div>

    <a href="{{ route('patient.appointments.index') }}"
        class="button button-secondary">
        ▤ Riwayat Reservasi
    </a>

</div>

{{-- Filter pencarian --}}
<div class="filter-card">

    <h2 class="filter-title">⌕ Filter Jadwal Konsultasi</h2>

    <form
        method="GET"
        action="{{ route('patient.schedules.index') }}">

        <div class="schedule-filter-grid">

            <div>
                <label for="search">Nama Dokter</label>

                <input
                    id="search"
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari nama dokter...">
            </div>

            <div>
                <label for="specialty_id">Spesialisasi</label>

                <select id="specialty_id" name="specialty_id">
                    <option value="">Semua Spesialisasi</option>

                    @foreach($specialties as $specialty)
                    <option
                        value="{{ $specialty->id }}"
                        @selected(request('specialty_id')==$specialty->id)
                        >
                        {{ $specialty->name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="date">Tanggal Praktik</label>

                <input
                    id="date"
                    type="date"
                    name="date"
                    value="{{ request('date') }}"
                    min="{{ now()->toDateString() }}">
            </div>

            <div>
                <label for="consultation_type">Jenis Konsultasi</label>

                <select id="consultation_type" name="consultation_type">
                    <option value="">Semua Jenis</option>

                    <option
                        value="online"
                        @selected(request('consultation_type')==='online' )>
                        Online
                    </option>

                    <option
                        value="clinic"
                        @selected(request('consultation_type')==='clinic' )>
                        Klinik
                    </option>
                </select>
            </div>

        </div>

        <div class="schedule-filter-actions">

            <button type="submit">
                Cari Jadwal →
            </button>

            <a
                href="{{ route('patient.schedules.index') }}"
                class="button button-secondary">
                Reset Filter
            </a>

        </div>

    </form>

</div>

{{-- Hasil pencarian --}}
<div class="schedule-result-heading">

    <div>
        <h2>Jadwal Tersedia</h2>
        <p>Jadwal praktik dokter yang dapat kamu pilih.</p>
    </div>

    <span class="schedule-result-count">
        {{ $schedules->total() }} jadwal ditemukan
    </span>

</div>

@if($schedules->isEmpty())

<div class="schedule-empty">

    <div class="schedule-empty-icon">▦</div>

    <h3>Belum Ada Jadwal Tersedia</h3>

    <p>
        Tidak ditemukan jadwal yang sesuai dengan pencarianmu.
        Coba ubah filter atau periksa kembali nanti.
    </p>

    <a
        href="{{ route('patient.schedules.index') }}"
        class="button button-secondary">
        Tampilkan Semua Jadwal
    </a>

</div>

@else

<div class="schedule-grid">

    @foreach($schedules as $schedule)

    <div class="schedule-card">

        <div class="schedule-doctor">

            <div class="schedule-doctor-avatar">
                {{ strtoupper(substr($schedule->doctor->user->name, 0, 1)) }}
            </div>

            <div>
                <h3>Dr. {{ $schedule->doctor->user->name }}</h3>
                <p>Dokter HealthConsult</p>
            </div>

        </div>

        <span class="schedule-specialty">
            {{ $schedule->doctor->specialty->name }}
        </span>

        <div class="schedule-info">

            <div class="schedule-info-row">
                <span>Tanggal praktik</span>
                <strong>
                    {{ $schedule->schedule_date->format('d M Y') }}
                </strong>
            </div>

            <div class="schedule-info-row">
                <span>Waktu</span>
                <strong>
                    {{ substr($schedule->start_time, 0, 5) }}
                    -
                    {{ substr($schedule->end_time, 0, 5) }}
                </strong>
            </div>

            <div class="schedule-info-row">
                <span>Jenis konsultasi</span>
                <strong>
                    {{ $schedule->consultation_type === 'online'
                                ? 'Online'
                                : 'Klinik' }}
                </strong>
            </div>

            <div class="schedule-info-row">
                <span>Ketersediaan</span>
                <strong>
                    <span class="badge badge-completed">Tersedia</span>
                </strong>
            </div>

        </div>

        <div class="schedule-fee">

            <small>Biaya konsultasi</small>

            <strong>
                Rp {{ number_format(
                            $schedule->doctor->consultation_fee,
                            0,
                            ',',
                            '.'
                        ) }}
            </strong>

            <a
                href="{{ route('patient.schedules.book', $schedule) }}"
                class="button schedule-book-button">
                Booking Sekarang →
            </a>

        </div>

    </div>

    @endforeach

</div>

<div class="schedule-pagination">
    {{ $schedules->links() }}
</div>

@endif

@endsection

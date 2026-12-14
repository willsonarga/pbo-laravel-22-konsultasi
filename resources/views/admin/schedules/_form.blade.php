<style>
    .schedule-form-section {
        padding-bottom: 22px;
        margin-bottom: 22px;
        border-bottom: 1px solid var(--border);
    }

    .schedule-form-section:last-of-type {
        border-bottom: 0;
        margin-bottom: 0;
    }

    .schedule-form-section h3 {
        margin: 0 0 5px;
        font-size: 16px;
    }

    .schedule-form-section>p {
        margin: 0 0 17px;
        font-size: 12px;
    }

    .schedule-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0 16px;
    }

    .schedule-form-field {
        min-width: 0;
    }

    .schedule-form-field.full-width {
        grid-column: 1 / -1;
    }

    .schedule-form-field label {
        margin-top: 12px;
    }

    .schedule-form-field input,
    .schedule-form-field select,
    .schedule-form-field textarea {
        background: #fbfcfe;
    }

    .schedule-form-help {
        display: block;
        margin-top: 5px;
        color: var(--muted);
        font-size: 11px;
    }

    .schedule-form-note {
        margin-top: 16px;
        padding: 13px 15px;
        border: 1px solid #d5e8f9;
        border-radius: 9px;
        background: #eff6fc;
        color: #52647a;
        font-size: 11px;
        line-height: 1.7;
    }

    .schedule-form-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
        margin-top: 20px;
    }

    .schedule-form-actions button,
    .schedule-form-actions .button {
        margin-top: 0;
    }

    @media(max-width: 600px) {
        .schedule-form-grid {
            grid-template-columns: 1fr;
        }

        .schedule-form-field.full-width {
            grid-column: auto;
        }
    }
</style>

<form
    action="{{ $schedule->exists
        ? route('admin.schedules.update', $schedule)
        : route('admin.schedules.store') }}"
    method="POST">
    @csrf

    @if($schedule->exists)
    @method('PUT')
    @endif

    {{-- DOKTER --}}
    <div class="schedule-form-section">

        <h3>Informasi Dokter</h3>
        <p>Pilih dokter yang akan memiliki jadwal konsultasi ini.</p>

        <div class="schedule-form-grid">

            <div class="schedule-form-field full-width">
                <label for="doctor_id">Dokter</label>

                <select
                    id="doctor_id"
                    name="doctor_id"
                    required>
                    <option value="">-- Pilih Dokter --</option>

                    @foreach($doctors as $doctor)
                    <option
                        value="{{ $doctor->id }}"
                        @selected(old('doctor_id', $schedule->doctor_id) == $doctor->id)
                        >
                        Dr. {{ $doctor->user->name }}
                        - {{ $doctor->specialty->name }}
                    </option>
                    @endforeach

                </select>
            </div>

        </div>

    </div>

    {{-- WAKTU PRAKTIK --}}
    <div class="schedule-form-section">

        <h3>Waktu Praktik</h3>
        <p>Tentukan tanggal serta rentang jam konsultasi.</p>

        <div class="schedule-form-grid">

            <div class="schedule-form-field full-width">
                <label for="schedule_date">Tanggal Praktik</label>

                <input
                    id="schedule_date"
                    type="date"
                    name="schedule_date"
                    value="{{ old('schedule_date', $schedule->schedule_date?->format('Y-m-d')) }}"
                    min="{{ now()->toDateString() }}"
                    required>
            </div>

            <div class="schedule-form-field">
                <label for="start_time">Jam Mulai</label>

                <input
                    id="start_time"
                    type="time"
                    name="start_time"
                    value="{{ old('start_time', $schedule->start_time ? substr($schedule->start_time, 0, 5) : '') }}"
                    required>
            </div>

            <div class="schedule-form-field">
                <label for="end_time">Jam Selesai</label>

                <input
                    id="end_time"
                    type="time"
                    name="end_time"
                    value="{{ old('end_time', $schedule->end_time ? substr($schedule->end_time, 0, 5) : '') }}"
                    required>
            </div>

        </div>

        <div class="schedule-form-note">
            Pastikan jam selesai lebih besar daripada jam mulai.
            Sistem juga memeriksa bentrok jadwal dokter.
        </div>

    </div>

    {{-- JENIS KONSULTASI --}}
    <div class="schedule-form-section">

        <h3>Jenis Konsultasi</h3>
        <p>Tentukan metode konsultasi untuk jadwal ini.</p>

        <div class="schedule-form-grid">

            <div class="schedule-form-field full-width">
                <label for="consultation_type">Metode Konsultasi</label>

                <select
                    id="consultation_type"
                    name="consultation_type"
                    required>
                    <option value="">-- Pilih Jenis --</option>

                    <option
                        value="online"
                        @selected(old('consultation_type', $schedule->consultation_type) === 'online')
                        >
                        Online
                    </option>

                    <option
                        value="clinic"
                        @selected(old('consultation_type', $schedule->consultation_type) === 'clinic')
                        >
                        Klinik
                    </option>

                </select>
            </div>

        </div>

    </div>

    {{-- CATATAN --}}
    <div class="schedule-form-section">

        <h3>Catatan Jadwal</h3>
        <p>Tambahkan informasi tambahan jika diperlukan.</p>

        <div class="schedule-form-field">
            <label for="notes">Catatan (Opsional)</label>

            <textarea
                id="notes"
                name="notes"
                rows="4"
                placeholder="Contoh: Jadwal konsultasi khusus...">{{ old('notes', $schedule->notes) }}</textarea>
        </div>

    </div>

    {{-- TOMBOL --}}
    <div class="schedule-form-actions">

        <button type="submit">
            {{ $schedule->exists ? 'Simpan Perubahan' : 'Tambah Jadwal' }}
        </button>

        <a
            href="{{ route('admin.schedules.index') }}"
            class="button button-secondary">
            Batal
        </a>

    </div>

</form>

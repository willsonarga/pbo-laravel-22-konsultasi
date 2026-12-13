<form
    action="{{ $schedule->exists
        ? route('admin.schedules.update', $schedule)
        : route('admin.schedules.store') }}"
    method="POST"
>
    @csrf

    @if($schedule->exists)
        @method('PUT')
    @endif

    <label>Dokter</label>

    <select
        name="doctor_id"
        required
        style="width:100%; padding:12px; border:1px solid #d4dce5; border-radius:8px"
    >
        <option value="">-- Pilih Dokter --</option>

        @foreach($doctors as $doctor)
            <option
                value="{{ $doctor->id }}"
                @selected(old('doctor_id', $schedule->doctor_id) == $doctor->id)
            >
                {{ $doctor->user->name }}
                - {{ $doctor->specialty->name }}
            </option>
        @endforeach
    </select>

    <label>Tanggal Praktik</label>

    <input
        type="date"
        name="schedule_date"
        value="{{ old('schedule_date', $schedule->schedule_date?->format('Y-m-d')) }}"
        min="{{ now()->toDateString() }}"
        required
    >

    <label>Jam Mulai</label>

    <input
        type="time"
        name="start_time"
        value="{{ old('start_time', $schedule->start_time ? substr($schedule->start_time, 0, 5) : '') }}"
        required
    >

    <label>Jam Selesai</label>

    <input
        type="time"
        name="end_time"
        value="{{ old('end_time', $schedule->end_time ? substr($schedule->end_time, 0, 5) : '') }}"
        required
    >

    <label>Jenis Konsultasi</label>

    <select
        name="consultation_type"
        required
        style="width:100%; padding:12px; border:1px solid #d4dce5; border-radius:8px"
    >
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

    <label>Catatan (Opsional)</label>

    <textarea
        name="notes"
        rows="4"
        style="width:100%; padding:12px; border:1px solid #d4dce5; border-radius:8px"
    >{{ old('notes', $schedule->notes) }}</textarea>

    <button type="submit">
        {{ $schedule->exists ? 'Simpan Perubahan' : 'Tambah Jadwal' }}
    </button>

    <a href="{{ route('admin.schedules.index') }}"
       class="button"
       style="background:#687789">
        Batal
    </a>
</form>

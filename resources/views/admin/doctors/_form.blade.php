<form
    action="{{ $doctor->exists
        ? route('admin.doctors.update', $doctor)
        : route('admin.doctors.store') }}"
    method="POST"
>
    @csrf

    @if($doctor->exists)
        @method('PUT')
    @endif

    <h3>Informasi Akun</h3>

    <label>Nama Lengkap Dokter</label>
    <input
        type="text"
        name="name"
        value="{{ old('name', $doctor->user?->name) }}"
        maxlength="100"
        required
    >

    <label>Email</label>
    <input
        type="email"
        name="email"
        value="{{ old('email', $doctor->user?->email) }}"
        required
    >

    <label>
        Password
        @if($doctor->exists)
            <span style="font-weight:normal">(kosongkan jika tidak ingin mengubah)</span>
        @endif
    </label>

    <input
        type="password"
        name="password"
        {{ $doctor->exists ? '' : 'required' }}
        minlength="8"
    >

    <h3 style="margin-top:30px">Informasi Profesional</h3>

    <label>Spesialisasi</label>
    <select name="specialty_id" required
        style="width:100%; padding:12px; border:1px solid #d4dce5; border-radius:8px">

        <option value="">-- Pilih Spesialisasi --</option>

        @foreach($specialties as $specialty)
            <option
                value="{{ $specialty->id }}"
                @selected(old('specialty_id', $doctor->specialty_id) == $specialty->id)
            >
                {{ $specialty->name }}
            </option>
        @endforeach
    </select>

    <label>Nomor Lisensi / STR</label>
    <input
        type="text"
        name="license_number"
        value="{{ old('license_number', $doctor->license_number) }}"
        maxlength="50"
        required
    >

    <label>Nomor Telepon</label>
    <input
        type="text"
        name="phone"
        value="{{ old('phone', $doctor->phone) }}"
        maxlength="20"
    >

    <label>Biografi</label>
    <textarea
        name="bio"
        rows="4"
        style="width:100%; padding:12px; border:1px solid #d4dce5; border-radius:8px"
    >{{ old('bio', $doctor->bio) }}</textarea>

    <label>Biaya Konsultasi (Rp)</label>
    <input
        type="number"
        name="consultation_fee"
        value="{{ old('consultation_fee', $doctor->consultation_fee ?? 0) }}"
        min="0"
        step="1000"
        required
    >

    <label>
        <input
            type="checkbox"
            name="is_active"
            value="1"
            style="width:auto"
            @checked(old('is_active', $doctor->is_active ?? true))
        >
        Dokter Aktif
    </label>

    <button type="submit">
        {{ $doctor->exists ? 'Simpan Perubahan' : 'Tambah Dokter' }}
    </button>

    <a href="{{ route('admin.doctors.index') }}"
       class="button"
       style="background:#687789">
        Batal
    </a>
</form>

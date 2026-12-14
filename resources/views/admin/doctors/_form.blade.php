<style>
    .doctor-form-section {
        padding-bottom: 22px;
        margin-bottom: 23px;
        border-bottom: 1px solid var(--border);
    }

    .doctor-form-section:last-of-type {
        border-bottom: 0;
        margin-bottom: 0;
    }

    .doctor-form-section h3 {
        margin: 0 0 5px;
        font-size: 16px;
    }

    .doctor-form-section>p {
        margin: 0 0 18px;
        font-size: 12px;
    }

    .doctor-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0 16px;
    }

    .doctor-form-field {
        min-width: 0;
    }

    .doctor-form-field.full-width {
        grid-column: 1 / -1;
    }

    .doctor-form-field label {
        margin-top: 12px;
    }

    .doctor-form-field input,
    .doctor-form-field select,
    .doctor-form-field textarea {
        background: #fbfcfe;
    }

    .doctor-form-help {
        display: block;
        margin-top: 5px;
        color: var(--muted);
        font-size: 11px;
    }

    .doctor-form-status {
        padding: 15px;
        border-radius: 10px;
        background: #f5f8fc;
    }

    .doctor-form-status label {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 0;
    }

    .doctor-form-status input {
        width: 17px;
        min-height: 17px;
        margin: 0;
        accent-color: var(--blue);
    }

    .doctor-form-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
        margin-top: 20px;
    }

    .doctor-form-actions button,
    .doctor-form-actions .button {
        margin-top: 0;
    }

    @media(max-width:600px) {
        .doctor-form-grid {
            grid-template-columns: 1fr;
        }

        .doctor-form-field.full-width {
            grid-column: auto;
        }
    }
</style>

<form
    action="{{ $doctor->exists
        ? route('admin.doctors.update', $doctor)
        : route('admin.doctors.store') }}"
    method="POST">
    @csrf

    @if($doctor->exists)
    @method('PUT')
    @endif

    {{-- INFORMASI AKUN --}}
    <div class="doctor-form-section">

        <h3>Informasi Akun</h3>
        <p>Informasi untuk akses login dokter ke dalam sistem.</p>

        <div class="doctor-form-grid">

            <div class="doctor-form-field">
                <label for="name">Nama Lengkap Dokter</label>

                <input
                    id="name"
                    type="text"
                    name="name"
                    value="{{ old('name', $doctor->user?->name) }}"
                    maxlength="100"
                    placeholder="Contoh: Budi Santoso"
                    autocomplete="name"
                    required>
            </div>

            <div class="doctor-form-field">
                <label for="email">Alamat Email</label>

                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email', $doctor->user?->email) }}"
                    placeholder="dokter@email.com"
                    autocomplete="email"
                    required>
            </div>

            <div class="doctor-form-field full-width">
                <label for="password">
                    Password

                    @if($doctor->exists)
                    <span style="font-weight:400;color:var(--muted);">
                        (Opsional)
                    </span>
                    @endif
                </label>

                <input
                    id="password"
                    type="password"
                    name="password"
                    minlength="8"
                    autocomplete="{{ $doctor->exists ? 'new-password' : 'new-password' }}"
                    placeholder="{{ $doctor->exists
                        ? 'Kosongkan jika tidak ingin mengubah password'
                        : 'Minimal 8 karakter' }}"
                    @if(!$doctor->exists) required @endif
                >

                @if($doctor->exists)
                <small class="doctor-form-help">
                    Password lama tidak akan berubah jika kolom ini dikosongkan.
                </small>
                @endif
            </div>

        </div>

    </div>

    {{-- INFORMASI PROFESIONAL --}}
    <div class="doctor-form-section">

        <h3>Informasi Profesional</h3>
        <p>Lengkapi identitas dan informasi layanan dokter.</p>

        <div class="doctor-form-grid">

            <div class="doctor-form-field full-width">
                <label for="specialty_id">Spesialisasi</label>

                <select id="specialty_id" name="specialty_id" required>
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
            </div>

            <div class="doctor-form-field">
                <label for="license_number">Nomor Lisensi / STR</label>

                <input
                    id="license_number"
                    type="text"
                    name="license_number"
                    value="{{ old('license_number', $doctor->license_number) }}"
                    maxlength="50"
                    placeholder="Nomor lisensi dokter"
                    required>
            </div>

            <div class="doctor-form-field">
                <label for="phone">Nomor Telepon</label>

                <input
                    id="phone"
                    type="tel"
                    name="phone"
                    value="{{ old('phone', $doctor->phone) }}"
                    maxlength="20"
                    placeholder="08xxxxxxxxxx">
            </div>

            <div class="doctor-form-field full-width">
                <label for="bio">Biografi Dokter</label>

                <textarea
                    id="bio"
                    name="bio"
                    rows="4"
                    placeholder="Tuliskan profil singkat dan pengalaman dokter...">{{ old('bio', $doctor->bio) }}</textarea>
            </div>

            <div class="doctor-form-field full-width">
                <label for="consultation_fee">
                    Biaya Konsultasi (Rupiah)
                </label>

                <input
                    id="consultation_fee"
                    type="number"
                    name="consultation_fee"
                    value="{{ old('consultation_fee', $doctor->consultation_fee ?? 0) }}"
                    min="0"
                    step="1000"
                    required>

                <small class="doctor-form-help">
                    Masukkan nominal biaya konsultasi dalam rupiah.
                </small>
            </div>

        </div>

    </div>

    {{-- STATUS DOKTER --}}
    <div class="doctor-form-section">

        <h3>Status Akun Dokter</h3>
        <p>Tentukan apakah dokter dapat menggunakan portal dokter.</p>

        <div class="doctor-form-status">

            <input type="hidden" name="is_active" value="0">

            <label for="is_active">
                <input
                    id="is_active"
                    type="checkbox"
                    name="is_active"
                    value="1"
                    @checked((bool) old('is_active', $doctor->is_active ?? true))
                >

                <span>
                    <strong>Aktifkan akun dokter</strong>
                    <small class="doctor-form-help">
                        Dokter aktif dapat mengakses portal dokter sesuai hak aksesnya.
                    </small>
                </span>
            </label>

        </div>

    </div>

    {{-- TOMBOL --}}
    <div class="doctor-form-actions">

        <button type="submit">
            {{ $doctor->exists ? 'Simpan Perubahan' : 'Tambah Dokter' }}
        </button>

        <a
            href="{{ route('admin.doctors.index') }}"
            class="button button-secondary">
            Batal
        </a>

    </div>

</form>

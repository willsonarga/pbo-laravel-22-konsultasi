<form
    action="{{ $specialty->exists
        ? route('admin.specialties.update', $specialty)
        : route('admin.specialties.store') }}"
    method="POST">
    @csrf

    @if($specialty->exists)
    @method('PUT')
    @endif

    <div class="form-group">
        <label for="name">Nama Spesialisasi</label>

        <input
            id="name"
            type="text"
            name="name"
            value="{{ old('name', $specialty->name) }}"
            placeholder="Contoh: Dokter Umum"
            maxlength="100"
            required>

        <small style="color:var(--muted);">
            Gunakan nama kategori spesialisasi yang jelas.
        </small>
    </div>

    <div class="form-group">
        <label for="description">Deskripsi</label>

        <textarea
            id="description"
            name="description"
            rows="5"
            maxlength="1000"
            placeholder="Tuliskan keterangan spesialisasi...">{{ old('description', $specialty->description) }}</textarea>
    </div>

    <div style="
        padding:15px;
        margin:16px 0;
        border-radius:10px;
        background:#f5f8fc;
    ">
        <label style="display:flex;align-items:center;gap:10px;margin:0;">
            <input
                type="hidden"
                name="is_active"
                value="0">

            <input
                type="checkbox"
                name="is_active"
                value="1"
                style="width:17px;min-height:17px;margin:0;"
                @checked((bool) old('is_active', $specialty->is_active ?? true))
            >

            <span>Aktifkan spesialisasi</span>
        </label>

        <small style="display:block;margin:7px 0 0 27px;color:var(--muted);">
            Spesialisasi aktif dapat digunakan pada pengelolaan dokter.
        </small>
    </div>

    <div style="display:flex;flex-wrap:wrap;gap:9px;">
        <button type="submit">
            {{ $specialty->exists ? 'Simpan Perubahan' : 'Tambah Spesialisasi' }}
        </button>

        <a
            href="{{ route('admin.specialties.index') }}"
            class="button button-secondary">
            Batal
        </a>
    </div>
</form>

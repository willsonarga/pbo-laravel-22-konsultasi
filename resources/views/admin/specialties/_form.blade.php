<form
    action="{{ $specialty->exists
        ? route('admin.specialties.update', $specialty)
        : route('admin.specialties.store') }}"
    method="POST"
>
    @csrf

    @if($specialty->exists)
        @method('PUT')
    @endif

    <label>Nama Spesialisasi</label>
    <input
        type="text"
        name="name"
        value="{{ old('name', $specialty->name) }}"
        placeholder="Contoh: Dokter Umum"
        maxlength="100"
        required
    >

    <label>Deskripsi</label>
    <textarea
        name="description"
        rows="4"
        style="width:100%; padding:12px; border:1px solid #d4dce5; border-radius:8px"
        placeholder="Deskripsi spesialisasi"
    >{{ old('description', $specialty->description) }}</textarea>

    <label>
        <input
            type="checkbox"
            name="is_active"
            value="1"
            style="width:auto"
            @checked(old('is_active', $specialty->is_active ?? true))
        >
        Aktif
    </label>

    <button type="submit">
        {{ $specialty->exists ? 'Simpan Perubahan' : 'Tambah Spesialisasi' }}
    </button>

    <a href="{{ route('admin.specialties.index') }}" class="button" style="background:#687789">
        Batal
    </a>
</form>

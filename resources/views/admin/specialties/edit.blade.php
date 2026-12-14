@extends('layouts.app')

@section('title', 'Edit Spesialisasi')

@section('content')

<div style="margin-bottom:22px;">
    <h1 style="margin:0 0 5px;">Edit Spesialisasi</h1>
    <p>Perbarui informasi kategori {{ $specialty->name }}.</p>
</div>

<div class="card" style="max-width:760px;">

    <h2>Perubahan Informasi</h2>

    <p>
        Periksa kembali perubahan sebelum menyimpannya.
    </p>

    @include('admin.specialties._form')

</div>

@endsection

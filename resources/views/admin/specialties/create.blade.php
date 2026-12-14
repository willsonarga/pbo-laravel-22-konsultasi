@extends('layouts.app')

@section('title', 'Tambah Spesialisasi')

@section('content')

<div style="margin-bottom:22px;">
    <h1 style="margin:0 0 5px;">Tambah Spesialisasi</h1>
    <p>Daftarkan kategori spesialisasi dokter baru ke dalam sistem.</p>
</div>

<div class="card" style="max-width:760px;">

    <h2>Informasi Spesialisasi</h2>

    <p>
        Lengkapi nama dan deskripsi kategori spesialisasi.
    </p>

    @include('admin.specialties._form')

</div>

@endsection

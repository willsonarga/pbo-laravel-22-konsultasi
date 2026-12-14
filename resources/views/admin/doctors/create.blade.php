@extends('layouts.app')

@section('title', 'Tambah Dokter')

@section('content')

<div style="margin-bottom:22px;">
    <h1 style="margin:0 0 5px;">Tambah Dokter</h1>
    <p>Daftarkan akun dan profil profesional dokter baru.</p>
</div>

<div class="card" style="max-width:900px;">

    <h2>Registrasi Dokter</h2>

    <p>
        Lengkapi informasi akun, spesialisasi, dan biaya konsultasi.
    </p>

    @include('admin.doctors._form')

</div>

@endsection

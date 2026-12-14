@extends('layouts.app')

@section('title', 'Tambah Jadwal Praktik')

@section('content')

<div style="margin-bottom:22px;">
    <h1 style="margin:0 0 5px;">Tambah Jadwal Praktik</h1>
    <p>Buat jadwal konsultasi baru untuk dokter.</p>
</div>

<div class="card" style="max-width:850px;">

    <h2>Informasi Jadwal</h2>

    <p>
        Lengkapi dokter, waktu praktik, dan jenis konsultasi.
    </p>

    @include('admin.schedules._form')

</div>

@endsection

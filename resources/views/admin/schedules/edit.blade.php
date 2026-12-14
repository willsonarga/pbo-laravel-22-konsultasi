@extends('layouts.app')

@section('title', 'Edit Jadwal Praktik')

@section('content')

<div style="margin-bottom:22px;">
    <h1 style="margin:0 0 5px;">Edit Jadwal Praktik</h1>
    <p>Perbarui informasi jadwal konsultasi dokter.</p>
</div>

<div class="card" style="max-width:850px;">

    <h2>Perubahan Jadwal</h2>

    <p>
        Periksa kembali tanggal dan waktu sebelum menyimpan.
    </p>

    @include('admin.schedules._form')

</div>

@endsection

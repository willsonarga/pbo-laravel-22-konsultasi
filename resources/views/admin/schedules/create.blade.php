@extends('layouts.app')

@section('title', 'Tambah Jadwal Praktik')

@section('content')

<div class="card">
    <h1>Tambah Jadwal Praktik</h1>
    <p>Tentukan dokter, tanggal, dan waktu konsultasi.</p>

    @include('admin.schedules._form')
</div>

@endsection

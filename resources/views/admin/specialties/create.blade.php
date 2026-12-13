@extends('layouts.app')

@section('title', 'Tambah Spesialisasi')

@section('content')

<div class="card">
    <h1>Tambah Spesialisasi</h1>
    <p>Masukkan informasi spesialisasi dokter.</p>

    @include('admin.specialties._form')
</div>

@endsection

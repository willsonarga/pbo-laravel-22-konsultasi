@extends('layouts.app')

@section('title', 'Tambah Dokter')

@section('content')

<div class="card">
    <h1>Tambah Dokter</h1>
    <p>Isi informasi akun dan profil profesional dokter.</p>

    @include('admin.doctors._form')
</div>

@endsection

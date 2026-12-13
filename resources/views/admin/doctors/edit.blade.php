@extends('layouts.app')

@section('title', 'Edit Dokter')

@section('content')

<div class="card">
    <h1>Edit Data Dokter</h1>
    <p>Perbarui informasi akun dan profil profesional.</p>

    @include('admin.doctors._form')
</div>

@endsection

@extends('layouts.app')

@section('title', 'Edit Spesialisasi')

@section('content')

<div class="card">
    <h1>Edit Spesialisasi</h1>
    <p>Perbarui informasi spesialisasi dokter.</p>

    @include('admin.specialties._form')
</div>

@endsection

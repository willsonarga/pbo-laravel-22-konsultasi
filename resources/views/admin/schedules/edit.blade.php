@extends('layouts.app')

@section('title', 'Edit Jadwal Praktik')

@section('content')

<div class="card">
    <h1>Edit Jadwal Praktik</h1>
    <p>Perbarui informasi jadwal praktik dokter.</p>

    @include('admin.schedules._form')
</div>

@endsection

@extends('layouts.app')

@section('title', 'Edit Dokter')

@section('content')

<div style="margin-bottom:22px;">
    <h1 style="margin:0 0 5px;">Edit Dokter</h1>
    <p>Perbarui informasi profesional Dr. {{ $doctor->user->name }}.</p>
</div>

<div class="card" style="max-width:900px;">

    <h2>Perubahan Informasi Dokter</h2>

    <p>
        Periksa kembali informasi sebelum menyimpan perubahan.
    </p>

    @include('admin.doctors._form')

</div>

@endsection

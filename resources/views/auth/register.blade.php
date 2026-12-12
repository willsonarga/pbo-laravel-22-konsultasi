@extends('layouts.app')

@section('title', 'Registrasi - HealthConsult')

@section('content')

<div class="card auth-card">
    <h1>Buat Akun Pasien</h1>
    <p>Daftar untuk melakukan konsultasi dengan dokter.</p>

    <form action="{{ route('register.store') }}" method="POST">
        @csrf

        <label>Nama Lengkap</label>
        <input
            type="text"
            name="name"
            value="{{ old('name') }}"
            required
        >

        <label>Email</label>
        <input
            type="email"
            name="email"
            value="{{ old('email') }}"
            required
        >

        <label>Password</label>
        <input
            type="password"
            name="password"
            required
        >

        <label>Konfirmasi Password</label>
        <input
            type="password"
            name="password_confirmation"
            required
        >

        <button type="submit" style="width:100%">
            Daftar
        </button>
    </form>

    <p>
        Sudah punya akun?
        <a href="{{ route('login') }}">Login</a>
    </p>
</div>

@endsection

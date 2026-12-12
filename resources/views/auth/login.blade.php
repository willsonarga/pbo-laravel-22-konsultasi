@extends('layouts.app')

@section('title', 'Login - HealthConsult')

@section('content')

<div class="card auth-card">
    <h1>Selamat Datang</h1>
    <p>Masuk ke sistem konsultasi dokter.</p>

    <form action="{{ route('login.store') }}" method="POST">
        @csrf

        <label>Email</label>
        <input
            type="email"
            name="email"
            value="{{ old('email') }}"
            placeholder="Masukkan email"
            required
        >

        <label>Password</label>
        <input
            type="password"
            name="password"
            placeholder="Masukkan password"
            required
        >

        <label>
            <input
                type="checkbox"
                name="remember"
                value="1"
                style="width:auto"
            >
            Ingat saya
        </label>

        <button type="submit" style="width:100%">
            Login
        </button>
    </form>

    <p>
        Belum punya akun?
        <a href="{{ route('register') }}">Daftar sekarang</a>
    </p>
</div>

@endsection

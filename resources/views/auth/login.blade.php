@extends('layouts.app')

@section('title', 'Login')

@section('content')

<style>
    .auth-layout {
        display: grid;
        grid-template-columns: 0.9fr 1.1fr;
        width: min(850px, 100%);
        margin: 20px auto;
        overflow: hidden;
        background: white;
        border: 1px solid var(--border);
        border-radius: 18px;
        box-shadow: var(--shadow);
    }

    .auth-intro {
        position: relative;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 40px;
        color: white;
        background: linear-gradient(145deg, #142d4e, #2476c7);
    }

    .auth-intro::after {
        content: "";
        position: absolute;
        width: 230px;
        height: 230px;
        right: -100px;
        bottom: -100px;
        border: 35px solid #ffffff18;
        border-radius: 50%;
    }

    .auth-symbol {
        display: grid;
        place-items: center;
        width: 55px;
        height: 55px;
        margin-bottom: 28px;
        border: 1px solid #ffffff50;
        border-radius: 15px;
        background: #ffffff20;
        font-size: 27px;
        font-weight: 800;
    }

    .auth-intro h2 {
        margin: 0 0 12px;
        color: white;
        font-size: 27px;
        line-height: 1.3;
    }

    .auth-intro p {
        margin: 0;
        color: #dceafa;
        font-size: 13px;
        line-height: 1.8;
    }

    .auth-benefit {
        margin-top: 28px;
        color: #e7f1ff;
        font-size: 12px;
        line-height: 2.2;
    }

    .auth-panel {
        padding: 42px;
    }

    .auth-panel h1 {
        margin: 0 0 6px;
        color: var(--navy);
        font-size: 25px;
    }

    .auth-description {
        margin: 0 0 25px;
        font-size: 13px;
    }

    .auth-field {
        margin-bottom: 17px;
    }

    .auth-field label {
        margin: 0 0 7px;
    }

    .auth-field input {
        min-height: 46px;
        background: #fbfcfe;
    }

    .auth-remember {
        display: flex;
        align-items: center;
        gap: 9px;
        margin: 8px 0 18px;
        color: #65748a;
        font-size: 12px;
        font-weight: 500;
    }

    .auth-remember input {
        width: 16px;
        min-height: 16px;
        margin: 0;
        accent-color: var(--blue);
    }

    .auth-submit {
        width: 100%;
        min-height: 46px;
        margin-top: 0;
    }

    .auth-switch {
        margin: 22px 0 0;
        text-align: center;
        font-size: 12px;
    }

    .auth-switch a {
        font-weight: 800;
    }

    @media(max-width: 650px) {
        .auth-layout {
            grid-template-columns: 1fr;
            margin: 5px auto;
        }

        .auth-intro {
            padding: 25px;
        }

        .auth-intro h2 {
            font-size: 22px;
        }

        .auth-symbol {
            width: 43px;
            height: 43px;
            margin-bottom: 17px;
            font-size: 22px;
        }

        .auth-benefit {
            margin-top: 13px;
        }

        .auth-panel {
            padding: 27px 22px;
        }
    }
</style>

<div class="auth-layout">

    <div class="auth-intro">
        <div class="auth-symbol">H</div>

        <h2>Konsultasi Kesehatan Lebih Mudah</h2>

        <p>
            Akses layanan konsultasi dokter melalui satu platform.
            Temukan jadwal praktik dan pantau reservasi dengan mudah.
        </p>

        <div class="auth-benefit">
            ✓ Informasi jadwal dokter<br>
            ✓ Reservasi konsultasi online dan klinik<br>
            ✓ Riwayat konsultasi terorganisasi
        </div>
    </div>

    <div class="auth-panel">

        <h1>Selamat Datang</h1>

        <p class="auth-description">
            Masuk menggunakan akun HealthConsult kamu.
        </p>

        <form action="{{ route('login.store') }}" method="POST">
            @csrf

            <div class="auth-field">
                <label for="email">Alamat Email</label>

                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="nama@email.com"
                    autocomplete="email"
                    required
                    autofocus>
            </div>

            <div class="auth-field">
                <label for="password">Password</label>

                <input
                    id="password"
                    type="password"
                    name="password"
                    placeholder="Masukkan password"
                    autocomplete="current-password"
                    required>
            </div>

            <label class="auth-remember">
                <input
                    type="checkbox"
                    name="remember"
                    value="1"
                    @checked(old('remember'))>
                Ingat saya
            </label>

            <button type="submit" class="auth-submit">
                Masuk ke Akun →
            </button>
        </form>

        <p class="auth-switch">
            Belum memiliki akun?
            <a href="{{ route('register') }}">Daftar sekarang</a>
        </p>

    </div>

</div>

@endsection

@extends('layouts.app')

@section('title', 'Registrasi Pasien')

@section('content')

<style>
    .register-layout {
        display: grid;
        grid-template-columns: 0.85fr 1.15fr;
        width: min(900px, 100%);
        margin: 15px auto;
        overflow: hidden;
        background: white;
        border: 1px solid var(--border);
        border-radius: 18px;
        box-shadow: var(--shadow);
    }

    .register-intro {
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 38px;
        color: white;
        background: linear-gradient(145deg, #142d4e, #2476c7);
    }

    .register-mark {
        display: grid;
        place-items: center;
        width: 55px;
        height: 55px;
        margin-bottom: 25px;
        border: 1px solid #ffffff50;
        border-radius: 15px;
        background: #ffffff20;
        font-size: 27px;
        font-weight: 800;
    }

    .register-intro h2 {
        margin: 0 0 12px;
        color: white;
        font-size: 25px;
    }

    .register-intro p {
        margin: 0;
        color: #dceafa;
        font-size: 13px;
        line-height: 1.8;
    }

    .register-features {
        margin-top: 25px;
        color: #e7f1ff;
        font-size: 12px;
        line-height: 2.2;
    }

    .register-panel {
        padding: 36px 40px;
    }

    .register-panel h1 {
        margin: 0 0 6px;
        font-size: 24px;
    }

    .register-description {
        margin: 0 0 20px;
        font-size: 12px;
    }

    .register-field {
        margin-bottom: 13px;
    }

    .register-field label {
        margin: 0 0 6px;
    }

    .register-field input {
        min-height: 43px;
        background: #fbfcfe;
    }

    .register-submit {
        width: 100%;
        min-height: 45px;
        margin-top: 7px;
    }

    .register-switch {
        margin: 20px 0 0;
        text-align: center;
        font-size: 12px;
    }

    .register-switch a {
        font-weight: 800;
    }

    .register-note {
        margin-top: 15px;
        padding: 11px 13px;
        border-radius: 8px;
        background: #eff6fc;
        color: #52647a;
        font-size: 11px;
        line-height: 1.6;
    }

    @media(max-width: 650px) {
        .register-layout {
            grid-template-columns: 1fr;
        }

        .register-intro {
            padding: 24px;
        }

        .register-intro h2 {
            font-size: 21px;
        }

        .register-mark {
            width: 43px;
            height: 43px;
            margin-bottom: 14px;
            font-size: 22px;
        }

        .register-features {
            margin-top: 12px;
        }

        .register-panel {
            padding: 27px 22px;
        }
    }
</style>

<div class="register-layout">

    <div class="register-intro">

        <div class="register-mark">H</div>

        <h2>Mulai Gunakan HealthConsult</h2>

        <p>
            Buat akun pasien untuk mencari jadwal dokter,
            mengajukan reservasi, dan memantau status konsultasi.
        </p>

        <div class="register-features">
            ✓ Pendaftaran akun pasien<br>
            ✓ Akses jadwal praktik dokter<br>
            ✓ Riwayat reservasi dalam satu tempat
        </div>

    </div>

    <div class="register-panel">

        <h1>Buat Akun Pasien</h1>

        <p class="register-description">
            Lengkapi informasi berikut untuk membuat akun.
        </p>

        <form action="{{ route('register.store') }}" method="POST">
            @csrf

            <div class="register-field">
                <label for="name">Nama Lengkap</label>

                <input
                    id="name"
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Masukkan nama lengkap"
                    autocomplete="name"
                    required>
            </div>

            <div class="register-field">
                <label for="email">Alamat Email</label>

                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="nama@email.com"
                    autocomplete="email"
                    required>
            </div>

            <div class="register-field">
                <label for="password">Password</label>

                <input
                    id="password"
                    type="password"
                    name="password"
                    placeholder="Buat password"
                    autocomplete="new-password"
                    required>
            </div>

            <div class="register-field">
                <label for="password_confirmation">
                    Konfirmasi Password
                </label>

                <input
                    id="password_confirmation"
                    type="password"
                    name="password_confirmation"
                    placeholder="Masukkan ulang password"
                    autocomplete="new-password"
                    required>
            </div>

            <div class="register-note">
                Pendaftaran melalui halaman ini secara otomatis
                membuat akun dengan peran pasien.
            </div>

            <button type="submit" class="register-submit">
                Buat Akun →
            </button>

        </form>

        <p class="register-switch">
            Sudah punya akun?
            <a href="{{ route('login') }}">Login di sini</a>
        </p>

    </div>

</div>

@endsection

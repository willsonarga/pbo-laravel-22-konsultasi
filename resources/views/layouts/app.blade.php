<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'HealthConsult') | HealthConsult</title>

    <style>
        :root {
            --navy: #142d4e;
            --navy-light: #1d416b;
            --blue: #2476c7;
            --blue-soft: #eaf3fc;
            --teal: #16a6a0;
            --background: #f4f7fb;
            --surface: #ffffff;
            --text: #243247;
            --muted: #758399;
            --border: #e5ebf2;
            --success: #16845b;
            --danger: #cf4646;
            --warning: #b7791f;
            --shadow: 0 8px 26px rgba(20, 45, 78, 0.06);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Inter, "Segoe UI", Arial, sans-serif;
            background: var(--background);
            color: var(--text);
            font-size: 14px;
            line-height: 1.6;
        }

        a {
            color: var(--blue);
            text-decoration: none;
        }

        a:hover {
            color: var(--navy);
        }

        button,
        input,
        select,
        textarea {
            font: inherit;
        }

        /* HEADER */

        .topbar {
            height: 74px;
            padding: 0 32px;
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            position: relative;
            z-index: 5;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            color: var(--navy);
            font-size: 19px;
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        .brand:hover {
            color: var(--navy-light);
        }

        .brand-mark {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--navy), var(--blue));
            color: white;
            display: grid;
            place-items: center;
            font-size: 21px;
            font-weight: 800;
        }

        .brand small {
            display: block;
            margin-top: -4px;
            color: var(--muted);
            font-size: 10px;
            font-weight: 500;
            letter-spacing: 0.4px;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: var(--blue-soft);
            color: var(--blue);
            display: grid;
            place-items: center;
            font-weight: 800;
            font-size: 16px;
        }

        .profile-info strong {
            display: block;
            color: var(--text);
            font-size: 13px;
        }

        .profile-info small {
            display: block;
            color: var(--muted);
            font-size: 11px;
            text-transform: capitalize;
        }

        .logout-form {
            margin: 0;
        }

        .logout-button {
            margin: 0;
            padding: 8px 13px;
            background: #fff1f1;
            color: var(--danger);
            border: 0;
            border-radius: 8px;
            font-weight: 700;
            cursor: pointer;
        }

        .logout-button:hover {
            background: #ffe2e2;
        }

        .guest-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* APP SHELL AND SIDEBAR */

        .app-shell {
            min-height: calc(100vh - 74px);
            display: grid;
            grid-template-columns: 250px minmax(0, 1fr);
        }

        .sidebar {
            background: var(--navy);
            color: #d9e6f5;
            padding: 26px 17px;
            display: flex;
            flex-direction: column;
        }

        .sidebar-heading {
            margin: 14px 12px 9px;
            color: #91a9c4;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.2px;
            text-transform: uppercase;
        }

        .sidebar-nav {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 13px;
            border-radius: 9px;
            color: #d9e6f5;
            font-size: 13px;
            font-weight: 600;
            transition: background 0.2s, color 0.2s;
        }

        .nav-link:hover {
            color: white;
            background: #ffffff14;
        }

        .nav-link.active {
            color: white;
            background: var(--blue);
            box-shadow: 0 5px 14px #071d36;
        }

        .nav-icon {
            width: 20px;
            text-align: center;
            font-size: 16px;
        }

        .sidebar-footer {
            margin-top: auto;
            padding: 18px 12px 0;
            color: #91a9c4;
            font-size: 11px;
            line-height: 1.7;
        }

        .workspace {
            min-width: 0;
        }

        .main-content {
            width: min(1320px, 100%);
            margin: 0 auto;
            padding: 34px 36px 50px;
        }

        /* PAGE HEADINGS */

        .page-heading {
            margin-bottom: 25px;
        }

        .page-heading h1 {
            margin: 0 0 5px;
            color: var(--navy);
            font-size: 27px;
            line-height: 1.3;
            letter-spacing: -0.7px;
        }

        .page-heading p {
            margin: 0;
            color: var(--muted);
        }

        h1,
        h2,
        h3 {
            color: var(--navy);
            line-height: 1.35;
        }

        h1 {
            font-size: 25px;
        }

        h2 {
            font-size: 19px;
        }

        h3 {
            font-size: 16px;
        }

        p {
            color: #66758a;
        }

        /* CARDS */

        .card {
            margin-bottom: 22px;
            padding: 24px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 15px;
            box-shadow: var(--shadow);
        }

        .card h1,
        .card h2,
        .card h3 {
            margin-top: 0;
        }

        .card> :last-child {
            margin-bottom: 0;
        }

        .auth-card {
            width: min(460px, 100%);
            margin: 35px auto;
            padding: 32px;
        }

        /* STATISTICS */

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(175px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .stats .card {
            margin: 0;
        }

        .stat {
            position: relative;
            overflow: hidden;
        }

        .stat p {
            margin: 0;
            font-size: 12px;
            font-weight: 600;
            color: var(--muted);
        }

        .stat h2 {
            margin: 8px 0 0;
            color: var(--blue);
            font-size: 30px;
            font-weight: 800;
        }

        /* FORMS */

        label {
            display: block;
            margin: 13px 0 7px;
            color: #34445b;
            font-size: 13px;
            font-weight: 700;
        }

        input,
        select,
        textarea {
            width: 100%;
            min-height: 43px;
            padding: 10px 12px;
            color: var(--text);
            background: white;
            border: 1px solid #d8e1eb;
            border-radius: 8px;
            outline: none;
            transition: border 0.2s, box-shadow 0.2s;
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: var(--blue);
            box-shadow: 0 0 0 3px #2476c71a;
        }

        input::placeholder,
        textarea::placeholder {
            color: #a0acbb;
        }

        /* BUTTONS */

        button,
        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 40px;
            margin-top: 12px;
            padding: 10px 16px;
            background: var(--blue);
            color: white;
            border: 1px solid transparent;
            border-radius: 8px;
            font-weight: 700;
            font-size: 13px;
            text-decoration: none;
            cursor: pointer;
            transition: background 0.2s, transform 0.2s;
        }

        button:hover,
        .button:hover {
            background: var(--navy-light);
            color: white;
        }

        button:active,
        .button:active {
            transform: translateY(1px);
        }

        .button-secondary {
            background: var(--blue-soft);
            color: var(--blue);
        }

        .button-secondary:hover {
            background: #dceafa;
            color: var(--navy);
        }

        .button-danger {
            background: #fff1f1;
            color: var(--danger);
        }

        .button-danger:hover {
            background: #ffe2e2;
            color: #a52f2f;
        }

        /* ALERTS */

        .message {
            margin-bottom: 18px;
            padding: 13px 16px;
            border: 1px solid transparent;
            border-radius: 9px;
            font-size: 13px;
        }

        .success {
            background: #eaf8f0;
            border-color: #ccebd9;
            color: #176b42;
        }

        .error {
            background: #fff0f0;
            border-color: #f4d2d2;
            color: #a12828;
        }

        /* TABLES */

        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            white-space: nowrap;
        }

        th {
            padding: 13px 14px;
            background: #f5f8fc;
            color: #52647a;
            font-size: 11px;
            font-weight: 800;
            text-align: left;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        td {
            padding: 14px;
            color: #46566c;
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
        }

        tbody tr:hover {
            background: #f9fbfe;
        }

        tbody tr:last-child td {
            border-bottom: 0;
        }

        /* STATUS BADGES */

        .badge {
            display: inline-flex;
            align-items: center;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 800;
        }

        .badge-pending {
            background: #fff5df;
            color: #9a6700;
        }

        .badge-confirmed {
            background: #e7f1ff;
            color: #2365ae;
        }

        .badge-completed {
            background: #e6f7ee;
            color: #16845b;
        }

        .badge-rejected,
        .badge-cancelled {
            background: #ffeded;
            color: #bd3d3d;
        }

        /* PAGINATION */

        nav[role="navigation"] {
            margin-top: 20px;
        }

        nav[role="navigation"] svg {
            width: 18px;
            height: 18px;
        }

        nav[role="navigation"] a,
        nav[role="navigation"] span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 34px;
            min-height: 34px;
            margin: 2px;
            padding: 5px 10px;
            border: 1px solid var(--border);
            border-radius: 7px;
            font-size: 12px;
        }

        /* GUEST PAGES */

        .guest-main {
            min-height: calc(100vh - 74px);
            width: min(1100px, 92%);
            margin: 0 auto;
            padding: 35px 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* RESPONSIVE */

        @media (max-width: 960px) {
            .app-shell {
                grid-template-columns: 215px minmax(0, 1fr);
            }

            .main-content {
                padding: 27px 22px 40px;
            }

            .topbar {
                padding: 0 22px;
            }
        }

        @media (max-width: 700px) {
            .topbar {
                height: auto;
                min-height: 68px;
                padding: 12px 16px;
                flex-wrap: wrap;
            }

            .brand {
                font-size: 17px;
            }

            .topbar-right {
                gap: 10px;
            }

            .profile-info {
                display: none;
            }

            .app-shell {
                display: block;
            }

            .sidebar {
                padding: 10px 12px;
                border-bottom: 1px solid #ffffff20;
            }

            .sidebar-heading,
            .sidebar-footer {
                display: none;
            }

            .sidebar-nav {
                flex-direction: row;
                overflow-x: auto;
                gap: 7px;
                padding-bottom: 2px;
            }

            .nav-link {
                flex: 0 0 auto;
                padding: 9px 12px;
                font-size: 12px;
                white-space: nowrap;
            }

            .nav-icon {
                width: auto;
            }

            .main-content {
                padding: 23px 15px 35px;
            }

            .page-heading h1 {
                font-size: 23px;
            }

            .card {
                padding: 18px;
                border-radius: 12px;
            }

            .auth-card {
                padding: 23px;
            }

            .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 11px;
            }

            .stat h2 {
                font-size: 25px;
            }

            .guest-main {
                min-height: calc(100vh - 68px);
                padding: 20px 0;
            }
        }

        @media (max-width: 380px) {
            .stats {
                grid-template-columns: 1fr;
            }

            .guest-actions .button {
                padding: 8px 10px;
            }
        }
    </style>
</head>

<body>

    {{-- HEADER --}}
    <header class="topbar">

        <a href="{{ url('/') }}" class="brand">
            <span class="brand-mark">H</span>
            <span>
                HealthConsult
                <small>DOCTOR CONSULTATION PLATFORM</small>
            </span>
        </a>

        <div class="topbar-right">
            @auth
            <div class="profile">
                <div class="avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <div class="profile-info">
                    <strong>{{ auth()->user()->name }}</strong>
                    <small>{{ auth()->user()->role }}</small>
                </div>
            </div>

            <form
                action="{{ route('logout') }}"
                method="POST"
                class="logout-form">
                @csrf

                <button class="logout-button" type="submit">
                    Logout
                </button>
            </form>
            @else
            <div class="guest-actions">
                <a href="{{ route('login') }}" class="button button-secondary">
                    Login
                </a>

                <a href="{{ route('register') }}" class="button">
                    Daftar
                </a>
            </div>
            @endauth
        </div>
    </header>

    @auth
    <div class="app-shell">

        {{-- SIDEBAR --}}
        <aside class="sidebar">

            @if(auth()->user()->role === 'admin')

            <div class="sidebar-heading">Menu Utama</div>

            <nav class="sidebar-nav">
                <a
                    href="{{ route('admin.dashboard') }}"
                    class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <span class="nav-icon">⌂</span>
                    Dashboard
                </a>
            </nav>

            <div class="sidebar-heading">Manajemen</div>

            <nav class="sidebar-nav">
                <a
                    href="{{ route('admin.specialties.index') }}"
                    class="nav-link {{ request()->routeIs('admin.specialties.*') ? 'active' : '' }}">
                    <span class="nav-icon">✚</span>
                    Spesialisasi
                </a>

                <a
                    href="{{ route('admin.doctors.index') }}"
                    class="nav-link {{ request()->routeIs('admin.doctors.*') ? 'active' : '' }}">
                    <span class="nav-icon">♙</span>
                    Dokter
                </a>

                <a
                    href="{{ route('admin.schedules.index') }}"
                    class="nav-link {{ request()->routeIs('admin.schedules.*') ? 'active' : '' }}">
                    <span class="nav-icon">▦</span>
                    Jadwal Praktik
                </a>
            </nav>

            <div class="sidebar-heading">Aktivitas</div>

            <nav class="sidebar-nav">
                <a
                    href="{{ route('admin.appointments.index') }}"
                    class="nav-link {{ request()->routeIs('admin.appointments.*') ? 'active' : '' }}">
                    <span class="nav-icon">▤</span>
                    Reservasi
                </a>

                <a
                    href="{{ route('admin.reports.index') }}"
                    class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                    <span class="nav-icon">▥</span>
                    Laporan
                </a>
            </nav>

            @elseif(auth()->user()->role === 'doctor')

            <div class="sidebar-heading">Menu Dokter</div>

            <nav class="sidebar-nav">
                <a
                    href="{{ route('doctor.dashboard') }}"
                    class="nav-link {{ request()->routeIs('doctor.dashboard') ? 'active' : '' }}">
                    <span class="nav-icon">⌂</span>
                    Dashboard
                </a>

                <a
                    href="{{ route('doctor.appointments.index') }}"
                    class="nav-link {{ request()->routeIs('doctor.appointments.*') ? 'active' : '' }}">
                    <span class="nav-icon">▤</span>
                    Reservasi Pasien
                </a>
            </nav>

            @elseif(auth()->user()->role === 'patient')

            <div class="sidebar-heading">Menu Pasien</div>

            <nav class="sidebar-nav">
                <a
                    href="{{ route('patient.dashboard') }}"
                    class="nav-link {{ request()->routeIs('patient.dashboard') ? 'active' : '' }}">
                    <span class="nav-icon">⌂</span>
                    Dashboard
                </a>

                <a
                    href="{{ route('patient.schedules.index') }}"
                    class="nav-link {{ request()->routeIs('patient.schedules.*') ? 'active' : '' }}">
                    <span class="nav-icon">▦</span>
                    Cari Jadwal
                </a>

                <a
                    href="{{ route('patient.appointments.index') }}"
                    class="nav-link {{ request()->routeIs('patient.appointments.*') ? 'active' : '' }}">
                    <span class="nav-icon">▤</span>
                    Riwayat Reservasi
                </a>
            </nav>

            @endif

            <div class="sidebar-footer">
                <strong>HealthConsult</strong><br>
                Sistem Booking Konsultasi Dokter<br>
                © {{ date('Y') }} HealthConsult
            </div>

        </aside>

        {{-- MAIN CONTENT --}}
        <div class="workspace">
            <main class="main-content">

                @if(session('success'))
                <div class="message success">
                    {{ session('success') }}
                </div>
                @endif

                @if(session('error'))
                <div class="message error">
                    {{ session('error') }}
                </div>
                @endif

                @if($errors->any())
                <div class="message error">
                    @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                    @endforeach
                </div>
                @endif

                @yield('content')

            </main>
        </div>

    </div>

    @else

    {{-- GUEST CONTENT: LOGIN AND REGISTER --}}
    <main class="guest-main">

        <div style="width: 100%;">

            @if(session('success'))
            <div class="message success">
                {{ session('success') }}
            </div>
            @endif

            @if(session('error'))
            <div class="message error">
                {{ session('error') }}
            </div>
            @endif

            @if($errors->any())
            <div class="message error">
                @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
                @endforeach
            </div>
            @endif

            @yield('content')

        </div>

    </main>

    @endauth

</body>

</html>
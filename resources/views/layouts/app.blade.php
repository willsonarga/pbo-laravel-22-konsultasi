<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Konsultasi Dokter')</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            color: #243247;
        }

        header {
            background: #123d61;
            color: white;
            padding: 18px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        header h2 {
            margin: 0;
            font-size: 20px;
        }

        header form {
            margin: 0;
        }

        main {
            width: min(1100px, 92%);
            margin: 35px auto;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 14px;
            box-shadow: 0 4px 15px #0000000a;
            margin-bottom: 20px;
        }

        .auth-card {
            max-width: 460px;
            margin: 55px auto;
        }

        label {
            display: block;
            margin: 14px 0 7px;
            font-weight: 600;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #d4dce5;
            border-radius: 8px;
        }

        button,
        .button {
            display: inline-block;
            background: #1479bd;
            color: white;
            border: 0;
            padding: 12px 18px;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            margin-top: 15px;
        }

        .logout-button {
            background: #ffffff20;
            margin: 0;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 15px;
        }

        .stat h2 {
            font-size: 30px;
            margin: 8px 0;
            color: #1479bd;
        }

        .message {
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .success {
            background: #e2f8e9;
            color: #176b35;
        }

        .error {
            background: #ffebeb;
            color: #a12828;
        }

        a {
            color: #1479bd;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #e5eaf0;
        }

        @media(max-width: 600px) {
            header {
                padding: 15px 4%;
                flex-wrap: wrap;
            }

            main {
                margin-top: 20px;
            }

            .card {
                padding: 18px;
            }
        }
    </style>
</head>

<body>

    <header>
        <h2>HealthConsult</h2>

        @auth
        <div>
            <span>{{ auth()->user()->name }}</span>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="logout-button" type="submit">
                    Logout
                </button>
            </form>
        </div>
        @endauth
    </header>

    <main>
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

</body>

</html>
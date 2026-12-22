<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CampusCare</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: #edf2f7;
            color: #26332b;
        }

        .container {
            display: flex;
            min-height: 100vh;
            padding: 25px;
            gap: 20px;
        }

        .sidebar {
            width: 230px;
            background: #20a65a;
            border-radius: 25px;
            padding: 30px 20px;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
        }

        .logo {
            color: white;
            font-size: 23px;
            font-weight: bold;
            text-align: center;
            margin-bottom: 55px;
        }

        .menu a {
            display: block;
            text-decoration: none;
            color: white;
            padding: 15px;
            margin-bottom: 10px;
            border-radius: 12px;
            transition: .2s;
        }

        .menu a:hover,
        .menu a.active {
            background: white;
            color: #20a65a;
        }

        .logout {
            margin-top: auto;
        }

        .logout button {
            width: 100%;
            border: none;
            padding: 14px;
            background: transparent;
            color: white;
            cursor: pointer;
            text-align: left;
            font-size: 15px;
        }

        .main {
            flex: 1;
            min-width: 0;
        }

        .topbar {
            background: white;
            padding: 22px 28px;
            border-radius: 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .content {
            background: white;
            padding: 30px;
            border-radius: 20px;
            min-height: 500px;
        }

        .content h2 {
            margin-bottom: 10px;
        }

        .subtitle {
            color: #89938c;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 13px;
            border: 1px solid #e0e7e2;
            background: #f8faf9;
            border-radius: 10px;
            outline-color: #20a65a;
        }

        .btn {
            background: #20a65a;
            color: white;
            border: none;
            padding: 13px 24px;
            border-radius: 10px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .btn:hover {
            background: #168449;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .table th, .table td {
            padding: 15px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }

        .status {
            padding: 7px 12px;
            border-radius: 20px;
            background: #fff3cd;
            color: #856404;
            font-size: 12px;
        }

        @media(max-width: 700px) {
            .container {
                padding: 10px;
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
            }

            .logo {
                margin-bottom: 20px;
            }

            .content {
                padding: 20px;
                overflow-x: auto;
            }
        }
    </style>
</head>

<body>
<div class="container">

    <aside class="sidebar">
        <div class="logo">CAMPUSCARE</div>

        <nav class="menu">
            <a href="{{ route('laporan.create') }}"
               class="{{ request()->routeIs('laporan.create') ? 'active' : '' }}">
                ▣ Pelaporan
            </a>

            <a href="{{ route('mahasiswa.laporan.index') }}"
               class="{{ request()->routeIs('mahasiswa.laporan.index') ? 'active' : '' }}">
                ◷ Cek Status
            </a>
        </nav>

        <form action="{{ route('logout') }}" method="POST" class="logout">
            @csrf
            <button type="submit">⇥ Logout</button>
        </form>
    </aside>

    <main class="main">
        <header class="topbar">
            <h3>CampusCare Dashboard</h3>
            <span>{{ auth()->user()->name ?? 'Pengguna' }}</span>
        </header>

        <section class="content">
            @yield('content')
        </section>
    </main>

</div>
</body>
</html>
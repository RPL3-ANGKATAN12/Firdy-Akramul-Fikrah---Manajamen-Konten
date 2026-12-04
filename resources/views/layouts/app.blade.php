<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Manajemen Konten')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="{{ asset('css/theme.css') }}" rel="stylesheet">

    <style>
        body {
            margin: 0;
            background: #fffaf5;
            font-family: Arial, sans-serif;
            color: #1e293b;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            background: linear-gradient(180deg,
                    #c2410c,
                    #9a3412);
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            padding: 30px 20px;
            overflow-y: auto;
            z-index: 100;
        }

        .sidebar h3 {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 35px;
        }

        .sidebar a {
            display: block;
            color: #fff7ed;
            text-decoration: none;
            padding: 13px 15px;
            margin-bottom: 8px;
            border-radius: 9px;
            transition: 0.2s ease;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: rgba(124, 45, 18, 0.3);
            color: white;
        }

        .main {
            margin-left: 250px;
            padding: 35px;
            min-height: 100vh;
            min-width: 0;
        }

        .topbar {
            background: white;
            border: 1px solid #ffedd5;
            border-radius: 14px;
            padding: 16px 22px;
            margin-bottom: 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .user-name {
            font-size: 14px;
            font-weight: 700;
            color: #1e293b;
        }

        .user-role {
            font-size: 12px;
            color: #64748b;
        }

        .btn-primary {
            background-color: #ea580c;
            border-color: #ea580c;
        }

        .btn-primary:hover {
            background-color: #c2410c;
            border-color: #c2410c;
        }

        .btn-outline-primary {
            color: #c2410c;
            border-color: #c2410c;
        }

        .btn-outline-primary:hover {
            background-color: #c2410c;
            border-color: #c2410c;
            color: white;
        }

        @media (max-width: 768px) {
            .sidebar {
                position: static;
                width: 100%;
                height: auto;
                padding: 20px;
            }

            .sidebar h3 {
                margin-bottom: 15px;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }
        }


        /* PERBAIKAN LAYOUT DASHBOARD */

        * {
            box-sizing: border-box;
        }

        html,
        body {
            width: 100%;
            max-width: 100%;
            margin: 0;
            overflow-x: hidden;
        }

        .sidebar {
            width: 250px;
            max-width: 250px;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            height: 100vh;
            z-index: 1000;
        }

        .main {
            margin-left: 250px;
            width: calc(100% - 250px);
            max-width: calc(100% - 250px);
            min-width: 0;
            padding: 35px;
            overflow-x: hidden;
        }

        .main .row {
            max-width: none;
        }

        .main .row>* {
            min-width: 0;
        }

        @media (max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                max-width: 100%;
                height: auto;
            }

            .main {
                margin-left: 0;
                width: 100%;
                max-width: 100%;
                padding: 20px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <h3>Media Content</h3>

        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            Dashboard
        </a>

        <a href="{{ route('platforms.index') }}" class="{{ request()->routeIs('platforms.*') ? 'active' : '' }}">
            Data Platform
        </a>

        <a href="{{ route('categories.index') }}" class="{{ request()->routeIs('categories.*') ? 'active' : '' }}">
            Data Kategori
        </a>

        <a href="{{ route('contents.index') }}" class="{{ request()->routeIs('contents.*') ? 'active' : '' }}">
            Transaksi Konten
        </a>

        @if (auth()->user()->role === 'superadmin')
            <a href="{{ route('employees.index') }}" class="{{ request()->routeIs('employees.*') ? 'active' : '' }}">
                Kelola Karyawan
            </a>
        @endif

        <hr>

        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit" class="btn btn-outline-light w-100">
                Logout
            </button>
        </form>

    </aside>

    <!-- KONTEN UTAMA -->
    <main class="main">

        <div class="topbar">

            <div>
                <strong>Sistem Manajemen Konten</strong>

                <div class="text-muted small">
                    @yield('page-title', 'Dashboard')
                </div>
            </div>

            <div class="text-end">

                <div class="user-name">
                    {{ auth()->user()->name }}
                </div>

                <div class="user-role">
                    {{ auth()->user()->role === 'superadmin' ? 'Superadmin' : 'Karyawan' }}
                </div>

            </div>

        </div>

        @yield('content')

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>

</html>

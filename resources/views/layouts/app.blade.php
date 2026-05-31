<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem Akademik')</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.0.8/css/dataTables.bootstrap5.min.css">

    @stack('styles')

    <style>
        :root {
            --primary-color: #ee4343;
            --primary-hover: #d43a3a;
            --warning-color: #ffc107;
            --text-color: #2b2d42;
            --text-light: #8d99ae;
            --light-bg: #f8f9fa;
            --white-bg: #ffffff;
            --sidebar-bg: #b00020;
            --sidebar-hover: rgba(255, 255, 255, 0.15);
            --border-color: #e9ecef;
            --transition: all 0.3s ease;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--light-bg);
            color: var(--text-color);
            min-height: 100vh;
            display: flex;
            transition: var(--transition);
        }

        /* ================= THEME LIGHT ================= */
        body.theme-light {
            background-color: var(--light-bg);
            color: var(--text-color);
        }

        /* ================= THEME DARK ================= */
        body.theme-dark {
            background-color: #121212;
            color: #f1f1f1;
        }

        body.theme-dark .header,
        body.theme-dark .footer,
        body.theme-dark .card,
        body.theme-dark .table {
            background-color: #1e1e1e !important;
            color: #f1f1f1;
        }

        body.theme-dark .sidebar {
            background-color: #7a0015;
        }

        body.theme-dark .content-wrapper {
            background-color: #121212;
        }

        body.theme-dark .table th,
        body.theme-dark .table td {
            border-color: #333;
        }

        /* ================= SIDEBAR ================= */
        .sidebar {
            width: 260px;
            background: var(--sidebar-bg);
            color: white;
            padding: 1.5rem 0;
            position: fixed;
            top: 0;
            bottom: 0;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .sidebar ul li a {
            color: rgba(255, 255, 255, 0.85);
            padding: 0.75rem 1rem;
            display: flex;
            align-items: center;
            border-radius: 8px;
            transition: var(--transition);
        }

        .sidebar ul li a:hover,
        .sidebar ul li a.active {
            background-color: var(--warning-color);
            color: #000;
        }

        /* ================= MAIN ================= */
        .main-wrapper {
            margin-left: 260px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            height: 100vh;
        }

        .header {
            height: 75px;
            background: var(--white-bg);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 2rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }

        .header-title-static {
            font-weight: 600;
            color: var(--primary-color);
        }

        .theme-switcher button {
            border: none;
            background: transparent;
            font-size: 1.2rem;
            cursor: pointer;
            margin-left: 10px;
        }

        .content-wrapper {
            flex-grow: 1;
            padding: 1.5rem;
            background-color: var(--light-bg);
            overflow-y: auto;
        }

        .footer {
            height: 60px;
            text-align: center;
            padding: 1rem;
            background: var(--white-bg);
            border-top: 1px solid var(--border-color);
        }
    </style>
</head>

<body>
    @auth
        @if (Auth::user()->role === 'admin')
            @include('layouts.sidebar-admin')
        @elseif (Auth::user()->role === 'dosen')
            @include('layouts.sidebar-dosen')
        @elseif (Auth::user()->role === 'mahasiswa')
            @include('layouts.sidebar-mahasiswa')
        @endif
    @endauth

    <div class="main-wrapper">
        <div class="header">
            <h3 class="header-title-static">Sistem Informasi Akademik Mahasiswa</h3>

            <div class="d-flex align-items-center">
                <div class="theme-switcher me-3">
                    <button onclick="setTheme('light')" title="Light Mode">☀️</button>
                    <button onclick="setTheme('dark')" title="Dark Mode">🌙</button>
                </div>

                @auth
                    <div class="user-avatar bg-danger text-white rounded-circle px-3 py-2">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                @endauth
            </div>
        </div>

        <div class="content-wrapper">
            @yield('content')
        </div>

        <footer class="footer">
            <p>&copy; {{ date('Y') }} Sistem Akademik - Ahmad Ardiansa</p>
        </footer>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        function setTheme(theme) {
            localStorage.setItem('theme', theme);
            document.body.classList.remove('theme-light', 'theme-dark');
            document.body.classList.add('theme-' + theme);
        }

        (function () {
            const savedTheme = localStorage.getItem('theme') || 'light';
            document.body.classList.add('theme-' + savedTheme);
        })();
    </script>

    @stack('scripts')
</body>

</html>

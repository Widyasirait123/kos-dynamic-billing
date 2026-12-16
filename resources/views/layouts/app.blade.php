<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Sistem Informasi Rumah Kos')</title>

    <style>
        * {
            box-sizing: border-box;
        }

        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --primary-soft: #eff6ff;
            --secondary: #64748b;
            --success: #16a34a;
            --success-soft: #dcfce7;
            --danger: #dc2626;
            --danger-dark: #b91c1c;
            --danger-soft: #fee2e2;
            --warning: #d97706;
            --warning-soft: #fef3c7;
            --dark: #0f172a;
            --text: #1e293b;
            --muted: #64748b;
            --border: #e2e8f0;
            --background: #f1f5f9;
            --white: #ffffff;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, Helvetica, sans-serif;
            background: linear-gradient(
                180deg,
                #eef4ff 0,
                #f8fafc 260px,
                #f1f5f9 100%
            );
            color: var(--text);
        }

        /* NAVBAR */

        .navbar {
            position: relative;
            z-index: 1000;
            padding: 16px 14px;
            background: linear-gradient(135deg, #1e3a8a, #2563eb);
            color: white;
            box-shadow: 0 3px 12px rgba(15, 23, 42, 0.15);
        }

        .navbar-content {
            width: 100%;
            margin: 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .navbar-left {
            display: flex;
            align-items: center;
            gap: 12px;
            min-height: 40px;
            min-width: 0;
        }

        .navbar-title {
            margin: 0;
            font-size: 21px;
            font-weight: 700;
            line-height: 40px;
            color: white;
        }

        .menu-toggle {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 40px;
            padding: 0;
            margin: 0;
            background: rgba(255, 255, 255, 0.15);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 7px;
            font-size: 20px;
            line-height: 1;
            cursor: pointer;
        }

        .menu-toggle:hover {
            background: rgba(255, 255, 255, 0.25);
            box-shadow: none;
            transform: none;
        }

        .navbar-user {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 14px;
            background: rgba(255, 255, 255, 0.14);
            border-radius: 20px;
            font-size: 14px;
            white-space: nowrap;
        }

        .role-badge {
            padding: 4px 9px;
            background: rgba(255, 255, 255, 0.20);
            color: white;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
        }

        /* LAYOUT */

        .app-layout {
            display: flex;
            min-height: calc(100vh - 67px);
        }

        /* SIDEBAR */

        .sidebar {
            width: 240px;
            flex-shrink: 0;
            padding: 24px 14px;
            background: linear-gradient(180deg, #123B83, #1e40af);
            border-right: 1px solid #1e40af;
            transition: 0.2s;
        }

        .sidebar-title {
            margin: 0 10px 14px;
            color: #bfdbfe;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .sidebar-menu {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .sidebar-link {
            display: block;
            padding: 11px 13px;
            color: #ffffff;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: 0.2s;
        }

        .sidebar-link:hover {
            background: rgba(255, 255, 255, 0.15);
            color: #ffffff;
        }

        .sidebar-link.active {
            background: #2878E5;
            color: #ffffff;
        }

        .sidebar-logout {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.25);
        }

        .sidebar-logout form {
            margin: 0;
        }

        .sidebar-logout button {
            width: 100%;
        }

        .sidebar.hide {
            width: 0;
            padding-left: 0;
            padding-right: 0;
            overflow: hidden;
            border-right: none;
        }

        /* OVERLAY */

        .sidebar-overlay {
            display: none;
        }

        /* CONTAINER */

        .main-content {
            width: calc(100% - 240px);
            flex: 1;
            min-width: 0;
        }

        .container {
            width: 100%;
            max-width: 1180px;
            margin: 32px auto;
            padding: 0 20px;
        }

        /* CARD */

        .card {
            padding: 25px;
            margin-bottom: 22px;
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 14px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.06);
        }

        .card h1 {
            color: var(--dark);
        }

        .card h2,
        .card h3 {
            color: #1e3a8a;
        }

        h1, h2, h3 {
            margin-top: 0;
        }

        h1 {
            margin-bottom: 10px;
            font-size: 28px;
        }

        h2 {
            font-size: 21px;
        }

        h3 {
            font-size: 17px;
        }

        p {
            line-height: 1.6;
        }

        /* DASHBOARD MENU */

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }

        .menu-card {
            display: block;
            min-height: 105px;
            padding: 22px;
            background: linear-gradient(145deg, #ffffff, #f8fbff);
            border: 1px solid #dbeafe;
            border-left: 5px solid var(--primary);
            border-radius: 13px;
            text-decoration: none;
            color: var(--text);
            box-shadow: 0 3px 12px rgba(15, 23, 42, 0.06);
            transition: 0.2s;
        }

        .menu-card:hover {
            transform: translateY(-4px);
            border-color: #93c5fd;
            box-shadow: 0 10px 24px rgba(37, 99, 235, 0.13);
        }

        .menu-card h3 {
            color: #1d4ed8;
        }

        /* TABLE */

        .table-responsive {
            width: 100%;
            overflow-x: auto;
            border: 1px solid var(--border);
            border-radius: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            padding: 13px 14px;
            border-bottom: 1px solid var(--border);
            text-align: left;
            white-space: nowrap;
            vertical-align: middle;
        }

        th {
            background: #eff6ff;
            color: #1e3a8a;
            font-size: 14px;
            font-weight: 700;
        }

        td {
            font-size: 14px;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tfoot th {
            background: #dbeafe;
            color: #1e3a8a;
        }

        /* FORM */

        .form-card {
            max-width: 750px;
            margin-left: auto;
            margin-right: auto;
        }

        .form-header {
            padding-bottom: 18px;
            margin-bottom: 22px;
            border-bottom: 1px solid var(--border);
        }

        .form-header h1 {
            margin-bottom: 6px;
        }

        .form-header p {
            margin: 0;
        }

        .form-group {
            margin-bottom: 4px;
        }

        .form-info {
            padding: 12px 14px;
            margin-bottom: 22px;
            background: var(--primary-soft);
            color: #1e40af;
            border-left: 4px solid var(--primary);
            border-radius: 8px;
            font-size: 14px;
            line-height: 1.5;
        }

        label {
            display: inline-block;
            margin-bottom: 2px;
            color: #334155;
            font-size: 14px;
            font-weight: 600;
        }

        input, select, textarea {
            width: 100%;
            padding: 11px 13px;
            margin-top: 6px;
            margin-bottom: 16px;
            background: white;
            color: var(--text);
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-family: inherit;
            font-size: 14px;
            outline: none;
            transition: 0.2s;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #60a5fa;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        input[readonly] {
            background: #f1f5f9;
            color: #64748b;
        }

        input[type="file"] {
            padding: 9px;
            background: #f8fafc;
        }

        textarea {
            resize: vertical;
        }

        .form-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            padding-top: 20px;
            margin-top: 8px;
            border-top: 1px solid var(--border);
        }

        /* BUTTON */

        button, .btn {
            display: inline-block;
            padding: 10px 17px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            text-align: center;
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
        }

        button:hover, .btn:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(37, 99, 235, 0.20);
        }

        .btn-secondary {
            background: var(--secondary);
        }

        .btn-secondary:hover {
            background: #475569;
        }

        .btn-danger {
            background: var(--danger);
        }

        .btn-danger:hover {
            background: var(--danger-dark);
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 9px;
        }

        .actions form {
            margin: 0;
        }

        /* ALERT */

        .alert-success {
            padding: 14px 16px;
            margin-bottom: 18px;
            background: var(--success-soft);
            color: #166534;
            border: 1px solid #86efac;
            border-left: 5px solid var(--success);
            border-radius: 9px;
        }

        .alert-error {
            padding: 14px 16px;
            margin-bottom: 18px;
            background: var(--danger-soft);
            color: #991b1b;
            border: 1px solid #fecaca;
            border-left: 5px solid var(--danger);
            border-radius: 9px;
        }

        .alert-error ul {
            margin-top: 8px;
            margin-bottom: 0;
            padding-left: 20px;
        }

        /* TEXT */

        .text-muted {
            color: var(--muted);
        }

        a {
            color: var(--primary);
        }

        /* BADGE */

        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
        }

        .badge-success {
            background: var(--success-soft);
            color: #166534;
        }

        .badge-warning {
            background: var(--warning-soft);
            color: #92400e;
        }

        .badge-danger {
            background: var(--danger-soft);
            color: #991b1b;
        }

        .badge-primary {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .badge-secondary {
            background: #e2e8f0;
            color: #475569;
        }

        /* RESPONSIVE */

        .table-responsive::-webkit-scrollbar {
            height: 8px;
        }

        .table-responsive::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }

        @media (max-width: 900px) {
            .menu-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {

            .navbar {
                padding: 10px 12px;
                min-height: 68px;
            }

            .navbar-content {
                gap: 8px;
                align-items: center;
            }

            .navbar-left {
                flex: 1;
                min-width: 0;
                gap: 8px;
            }

            .navbar-title {
                font-size: 16px;
                line-height: 1.3;
                white-space: normal;
            }

            .navbar-user {
                flex-shrink: 0;
                gap: 6px;
                padding: 6px 9px;
                font-size: 11px;
                white-space: nowrap;
            }

            .role-badge {
                padding: 3px 7px;
                font-size: 10px;
            }

            .app-layout {
                position: relative;
            }

            .sidebar {
                position: fixed;
                top: 68px;
                left: -250px;
                bottom: 0;
                width: 240px;
                z-index: 900;
                overflow-y: auto;
                background: linear-gradient(180deg, #123B83, #1e40af);
                box-shadow: 5px 0 15px rgba(15, 23, 42, 0.12);
            }

            .sidebar.show {
                left: 0;
            }

            .sidebar.hide {
                width: 240px;
                padding: 24px 14px;
            }

            .sidebar-overlay.show {
                display: block;
                position: fixed;
                top: 68px;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(15, 23, 42, 0.45);
                z-index: 800;
            }

            .main-content {
                width: 100%;
            }

            .container {
                margin: 20px auto;
                padding: 0 14px;
            }

            .menu-grid {
                grid-template-columns: 1fr;
            }

            .card {
                padding: 18px;
                border-radius: 11px;
            }

            h1 {
                font-size: 23px;
            }

            h2 {
                font-size: 19px;
            }

            th, td {
                padding: 11px;
                font-size: 13px;
            }
        }

        @media (max-width: 480px) {

            .navbar {
                padding: 10px 8px;
            }

            .navbar-content {
                gap: 5px;
            }

            .navbar-left {
                gap: 7px;
            }

            .menu-toggle {
                width: 30px;
                height: 30px;
                flex: 0 0 30px;
                font-size: 16px;
            }

            .navbar-title {
                max-width: 140px;
                font-size: 14px;
                line-height: 1.35;
                white-space: normal;
            }

            .navbar-user {
                flex-shrink: 0;
                gap: 5px;
                padding: 6px 7px;
                font-size: 10px;
                white-space: nowrap;
            }

            .role-badge {
                padding: 3px 6px;
                font-size: 9px;
            }

            .navbar-user span:first-child {
                display: inline-block;
            }

            .container {
                padding: 0 10px;
                margin: 15px auto;
            }

            .card {
                padding: 15px;
                margin-bottom: 14px;
            }

            h1 {
                font-size: 19px;
            }

            h2 {
                font-size: 16px;
            }

            h3 {
                font-size: 14px;
            }

            p {
                font-size: 12px;
                line-height: 1.5;
            }

            .menu-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .menu-card {
                min-height: auto;
                padding: 16px;
            }

            .menu-card h3 {
                font-size: 14px;
            }

            .menu-card p {
                font-size: 12px;
            }

            .actions {
                flex-direction: column;
                align-items: stretch;
            }

            .actions .btn,
            .actions button,
            .actions form {
                width: 100%;
            }

            .actions form button {
                width: 100%;
            }

            .form-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .form-actions .btn,
            .form-actions button {
                width: 100%;
            }
        }
    </style>

    @stack('styles')

</head>

<body>

    @php
        $halamanUtama = request()->is('/');

        $halamanAuth = request()->routeIs(
            'login',
            'register',
            'password.request',
            'password.reset'
        );

        $gunakanLayoutDashboard = auth()->check()
            && !$halamanAuth
            && !$halamanUtama;
    @endphp

    {{-- NAVBAR --}}

    @if (!$halamanUtama)

        <nav class="navbar">

            <div class="navbar-content">

                <div class="navbar-left">

                    @if ($gunakanLayoutDashboard)

                        <button
                            type="button"
                            class="menu-toggle"
                            onclick="toggleSidebar()"
                            aria-label="Buka menu"
                        >
                            ☰
                        </button>

                    @endif

                    <h1 class="navbar-title">
                        Sistem Informasi Rumah Kos
                    </h1>

                </div>

                @if ($gunakanLayoutDashboard)

                    <div class="navbar-user">

                        <span class="role-badge">
                            {{ auth()->user()->role }}
                        </span>

                        <span>
                            @if (auth()->user()->role === 'Pemilik Kos')
                                {{ auth()->user()->nama_kos }}
                            @else
                                {{ auth()->user()->nama }}
                            @endif
                        </span>

                    </div>

                @endif

            </div>

        </nav>

    @endif

    {{-- HALAMAN DASHBOARD --}}

    @if ($gunakanLayoutDashboard)

        <div class="app-layout">

            {{-- SIDEBAR --}}

            <aside class="sidebar" id="sidebar">

                <p class="sidebar-title">
                    Menu
                </p>

                <div class="sidebar-menu">

                    @if (auth()->user()->role === 'Pemilik Kos')

                        <a
                            href="{{ route('dashboard') }}"
                            class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                        >
                            Dashboard
                        </a>

                        <a
                            href="{{ route('penghuni.index') }}"
                            class="sidebar-link {{ request()->routeIs('penghuni.index', 'penghuni.create', 'penghuni.edit') ? 'active' : '' }}"
                        >
                            Data Penghuni
                        </a>

                        <a
                            href="{{ route('kamar.index') }}"
                            class="sidebar-link {{ request()->routeIs('kamar.*') ? 'active' : '' }}"
                        >
                            Data Kamar
                        </a>

                        <a
                            href="{{ route('komponen-biaya.index') }}"
                            class="sidebar-link {{ request()->routeIs('komponen-biaya.*') ? 'active' : '' }}"
                        >
                            Komponen Biaya
                        </a>

                        <a
                            href="{{ route('tagihan.index') }}"
                            class="sidebar-link {{ request()->routeIs('tagihan.*') ? 'active' : '' }}"
                        >
                            Tagihan
                        </a>

                        <a
                            href="{{ route('verifikasi-pembayaran.index') }}"
                            class="sidebar-link {{ request()->routeIs('verifikasi-pembayaran.*') ? 'active' : '' }}"
                        >
                            Verifikasi Pembayaran
                        </a>

                        <a
                            href="{{ route('laporan.index') }}"
                            class="sidebar-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}"
                        >
                            Laporan
                        </a>

                    @elseif (auth()->user()->role === 'Penghuni')

                        <a
                            href="{{ route('penghuni.dashboard') }}"
                            class="sidebar-link {{ request()->routeIs('penghuni.dashboard') ? 'active' : '' }}"
                        >
                            Dashboard
                        </a>

                        <a
                            href="{{ route('penghuni.riwayat') }}"
                            class="sidebar-link {{ request()->routeIs('penghuni.riwayat') ? 'active' : '' }}"
                        >
                            Riwayat Tagihan dan Pembayaran
                        </a>

                        <a
                            href="{{ route('penghuni.password.edit') }}"
                            class="sidebar-link {{ request()->routeIs('penghuni.password.*') ? 'active' : '' }}"
                        >
                            Ubah Password
                        </a>

                    @endif

                </div>

                {{-- LOGOUT --}}

                <div class="sidebar-logout">

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button type="submit" class="btn-danger">
                            Logout
                        </button>
                    </form>

                </div>

            </aside>

            {{-- OVERLAY SIDEBAR --}}

            <div
                class="sidebar-overlay"
                id="sidebarOverlay"
                onclick="closeSidebar()"
            ></div>

            {{-- KONTEN UTAMA --}}

            <main class="main-content">

                <div class="container">

                    @if (session('success'))
                        <div class="alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert-error">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if ($errors->any())

                        <div class="alert-error">

                            <strong>Terjadi kesalahan:</strong>

                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>

                        </div>

                    @endif

                    @yield('content')

                </div>

            </main>

        </div>

    @else

        {{-- HALAMAN UTAMA, LOGIN DAN REGISTRASI --}}

        <main class="container">

            @if (session('success'))
                <div class="alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert-error">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())

                <div class="alert-error">

                    <strong>Terjadi kesalahan:</strong>

                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>

            @endif

            @yield('content')

        </main>

    @endif

    {{-- JAVASCRIPT SIDEBAR --}}

    <script>
        function toggleSidebar() {

            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');

            if (!sidebar || !overlay) {
                return;
            }

            if (window.innerWidth <= 768) {

                sidebar.classList.toggle('show');
                overlay.classList.toggle('show');

            } else {

                sidebar.classList.toggle('hide');

            }
        }

        function closeSidebar() {

            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');

            if (!sidebar || !overlay) {
                return;
            }

            sidebar.classList.remove('show');
            overlay.classList.remove('show');

        }

        window.addEventListener('resize', function () {

            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');

            if (window.innerWidth > 768) {

                if (sidebar) {
                    sidebar.classList.remove('show');
                }

                if (overlay) {
                    overlay.classList.remove('show');
                }

            }

        });
    </script>

    @stack('scripts')

</body>
</html>
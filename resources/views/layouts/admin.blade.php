
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin - Sistem Informasi AK/I')</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f7fb;
            color: #243247;
        }

        .admin-sidebar {
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            width: 260px;
            overflow-y: auto;
            background: #142b4a;
            color: #fff;
            z-index: 1000;
            transition: transform .25s ease;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 22px 18px;
            border-bottom: 1px solid rgba(255,255,255,.12);
        }

        .brand-logo {
            display: grid;
            place-items: center;
            width: 46px;
            height: 46px;
            flex-shrink: 0;
            border-radius: 12px;
            background: #2674df;
            font-weight: bold;
            font-size: 15px;
        }

        .brand-text {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .brand-text strong {
            font-size: 14px;
        }

        .brand-text small {
            color: #b8c9e0;
            font-size: 12px;
        }

        .sidebar-menu {
            padding: 12px;
        }

        .menu-heading {
            padding: 18px 10px 8px;
            color: #9db2ce;
            font-size: 10px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
            min-height: 43px;
            margin-bottom: 4px;
            padding: 11px 12px;
            border: 0;
            border-radius: 8px;
            background: transparent;
            color: #e2eaf5;
            text-align: left;
            text-decoration: none;
            font: inherit;
            font-size: 13px;
            cursor: pointer;
            transition: background .2s ease;
        }

        .menu-link:hover,
        .menu-link.active {
            background: #2674df;
            color: #fff;
        }

        .menu-icon {
            width: 20px;
            flex-shrink: 0;
            text-align: center;
            font-size: 17px;
        }

        .sidebar-footer {
            margin-top: 15px;
            padding-top: 12px;
            border-top: 1px solid rgba(255,255,255,.12);
        }

        .sidebar-footer form {
            margin: 0;
        }

        .logout-link {
            color: #ffd2d2;
        }

        .admin-main {
            min-height: 100vh;
            margin-left: 260px;
            transition: margin-left .25s ease;
        }

        .admin-navbar {
            position: sticky;
            top: 0;
            z-index: 900;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            min-height: 78px;
            padding: 14px 25px;
            background: #fff;
            border-bottom: 1px solid #e5eaf1;
        }

        .navbar-left,
        .navbar-right,
        .admin-identity {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .sidebar-toggle {
            width: 40px;
            height: 40px;
            border: 1px solid #e0e6ef;
            border-radius: 9px;
            background: #fff;
            color: #243247;
            font-size: 20px;
            cursor: pointer;
        }

        .navbar-title h1 {
            margin: 0 0 5px;
            font-size: 19px;
        }

        .navbar-title p {
            margin: 0;
            color: #78869a;
            font-size: 12px;
        }

        .admin-avatar {
            display: grid;
            place-items: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #e1edff;
            color: #1757a6;
            font-weight: bold;
        }

        .admin-name {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .admin-name strong {
            font-size: 13px;
        }

        .admin-name small {
            color: #78869a;
            font-size: 11px;
        }

        .navbar-logout {
            padding: 10px 13px;
            border: 1px solid #f1d1d1;
            border-radius: 8px;
            background: #fff5f5;
            color: #b42323;
            cursor: pointer;
        }

        .admin-content {
            padding: 25px;
        }

        .success-alert {
            margin-bottom: 20px;
            padding: 14px 16px;
            border: 1px solid #b7e4c7;
            border-radius: 9px;
            background: #eaf8ef;
            color: #176b36;
        }

        body.sidebar-collapsed .admin-sidebar {
            transform: translateX(-100%);
        }

        body.sidebar-collapsed .admin-main {
            margin-left: 0;
        }

        @media (max-width: 760px) {
            .admin-sidebar {
                box-shadow: 8px 0 24px rgba(0,0,0,.15);
            }

            .admin-main {
                margin-left: 0;
            }

            body:not(.sidebar-collapsed)::after {
                position: fixed;
                inset: 0;
                z-index: 950;
                background: rgba(0,0,0,.25);
                content: "";
                pointer-events: none;
            }

            .admin-navbar {
                padding: 12px;
            }

            .navbar-title h1 {
                font-size: 16px;
            }

            .navbar-title p,
            .admin-name,
            .navbar-logout {
                display: none;
            }

            .admin-content {
                padding: 15px;
            }
        }
    </style>

    @stack('styles')
</head>
<body>
    @include('layouts.partials.admin-sidebar')

    <div class="admin-main">
        @include('layouts.partials.admin-navbar')

        <main class="admin-content">
            @if (session('success'))
                <div class="success-alert">
                    {{ session('success') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sidebar = document.getElementById('adminSidebar');
            const toggle = document.getElementById('sidebarToggle');

            if (!sidebar || !toggle) return;

            function updateSidebar() {
                const closed =
                    document.body.classList.contains('sidebar-collapsed');

                toggle.setAttribute('aria-expanded', String(!closed));
                toggle.setAttribute(
                    'aria-label',
                    closed ? 'Buka sidebar' : 'Tutup sidebar'
                );
            }

            toggle.addEventListener('click', function () {
                document.body.classList.toggle('sidebar-collapsed');
                updateSidebar();
            });

            updateSidebar();
        });
    </script>

    @stack('scripts')
</body>
</html>

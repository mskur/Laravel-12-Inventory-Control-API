<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Inventory System')</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Font & Bootstrap --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * {
            box-sizing: border-box;
        }

        html, body {
            height: 100%;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f3f4f6;
            margin: 0;
        }

        .layout-root {
            display: flex;
            width: 100%;
            min-height: 100vh;
        }

        .sidebar {
            background: #111827;
            color: #e5e7eb;
            width: 240px;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
        }

        .sidebar .brand {
            font-size: 18px;
            font-weight: 600;
            padding: 16px 20px;
            border-bottom: 1px solid #1f2937;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .sidebar .nav-link {
            color: #9ca3af;
            font-size: 14px;
            padding: 10px 18px;
            border-radius: 8px;
            margin: 4px 12px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar .nav-link i {
            width: 18px;
            text-align: center;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: #1f2937;
            color: #f9fafb;
        }

        .main-wrapper {
            flex: 1;              /* <- ini bikin area kanan ngikutin lebar layar */
            display: flex;
            flex-direction: column;
            background-color: #f3f4f6;
        }

        .topbar {
            height: 64px;
            background: #ffffff;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 24px;
        }

        .content-wrapper {
            flex: 1;
            padding: 24px;       /* cuma padding, TIDAK ada max-width / center */
            width: 100%;
        }

        .page-title {
            font-size: 22px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #111827;
        }

        .page-subtitle {
            font-size: 13px;
            color: #6b7280;
            margin-bottom: 20px;
        }

        footer {
            font-size: 12px;
            color: #9ca3af;
            text-align: center;
            padding: 10px 0;
            background: transparent;
        }

        .card-stat {
            border: 0;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(15,23,42,0.08);
        }

        .card-stat-icon {
            width: 44px;
            height: 44px;
            border-radius: 999px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        @media (max-width: 991.98px) {
            .sidebar {
                position: fixed;
                z-index: 1050;
                transform: translateX(-100%);
                transition: transform 0.2s ease-in-out;
                height: 100%;
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-wrapper {
                margin-left: 0;
            }
        }

        .btn-toggle-sidebar {
            display: none;
        }

        @media (max-width: 991.98px) {
            .btn-toggle-sidebar {
                display: inline-flex;
            }
        }
    </style>

    @stack('styles')
</head>
<body>

<div class="layout-root">

    {{-- SIDEBAR --}}
    <nav id="sidebar" class="sidebar">
        <div class="brand">
            <i class="fa-solid fa-boxes-stacked"></i>
            <span>Inventory</span>
        </div>

        <div class="px-2 pt-3 flex-grow-1">
            <a href="{{ route('dashboard') }}"
               class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-gauge"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('products.index') }}"
            class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
                <i class="fa-solid fa-box"></i>
                <span>Produk</span>
            </a>

            <a href="{{ route('categories.index') }}"
            class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                <i class="fa-solid fa-tags"></i>
                <span>Kategori</span>
            </a>

            <a href="{{ route('stock-movements.index') }}"
            class="nav-link {{ request()->routeIs('stock-movements.*') ? 'active' : '' }}">
                <i class="fa-solid fa-arrow-right-arrow-left"></i>
                <span>Pergerakan Stok</span>
            </a>

            {{-- Hanya tampil jika role superadmin --}}
            @auth
                @if(auth()->user()->role_user === 'superadmin')
                    <a href="{{ route('users.index') }}" 
                        class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-users"></i>
                        <span>Pengguna</span>
                    </a>
                @endif
            @endauth

        </div>

        <div class="p-3 border-top border-secondary-subtle mt-auto">
            <div class="d-flex align-items-center justify-content-between">
                <div style="font-size: 12px;">
                    <div style="color:#9ca3af;">Versi</div>
                    <div style="color:#e5e7eb;">v1.0.0</div>
                </div>
                <a href="{{ route('logout') }}" class="btn btn-sm btn-outline-light">
                    <i class="fa-solid fa-right-from-bracket"></i>
                </a>
            </div>
        </div>
    </nav>

    {{-- MAIN WRAPPER --}}
    <div class="main-wrapper">

        {{-- TOPBAR --}}
        <header class="topbar">
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-sm btn-outline-secondary btn-toggle-sidebar d-lg-none"
                        type="button" onclick="toggleSidebar()">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <div class="topbar-title">
                    @yield('top_title', 'Dashboard')
                </div>
            </div>

            <div class="topbar-user">
                @auth
                    <span>{{ auth()->user()->name_user }}</span>
                    <span class="text-muted">({{ auth()->user()->role_user }})</span>
                @endauth
            </div>
        </header>

        {{-- CONTENT --}}
        <main class="content-wrapper">
            <h1 class="page-title">@yield('page_title', 'Dashboard')</h1>
            <div class="page-subtitle">@yield('page_subtitle')</div>

            @yield('content')
        </main>

        {{-- FOOTER --}}
        <footer>
            © {{ date('Y') }} Inventory System. Dibuat untuk belajar Laravel.
        </footer>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        sidebar.classList.toggle('show');
    }
</script>

@stack('scripts')
</body>
</html>

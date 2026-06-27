<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — {{ config('app.name') }}</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- SweetAlert2 -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">

    <style>
        :root {
            --sidebar-width: 260px;
            --topbar-height: 64px;
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --sidebar-bg: #1e1b4b;
            --sidebar-text: #c7d2fe;
            --sidebar-active: #6366f1;
        }

        * { font-family: 'Inter', sans-serif; }
        body { background: #f8f9fc; min-height: 100vh; }

        /* ── Sidebar ─────────────────────────────────── */
        #sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--sidebar-bg);
            position: fixed;
            top: 0; left: 0;
            z-index: 1000;
            transition: transform .25s ease;
            overflow-y: auto;
            overflow-x: hidden;
        }
        #sidebar::-webkit-scrollbar { width: 4px; }
        #sidebar::-webkit-scrollbar-track { background: transparent; }
        #sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,.15); border-radius: 2px; }
        #sidebar::-webkit-scrollbar-thumb:hover { background: rgba(255,255,255,.28); }
        #sidebar .sidebar-brand {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid rgba(255,255,255,.08);
        }
        #sidebar .sidebar-brand h5 {
            color: #fff;
            font-weight: 700;
            font-size: .95rem;
            margin: 0;
        }
        #sidebar .sidebar-brand small {
            color: var(--sidebar-text);
            font-size: .72rem;
        }
        #sidebar .nav-section {
            padding: .75rem 1.5rem .25rem;
            font-size: .7rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: rgba(199,210,254,.4);
        }
        #sidebar .nav-link {
            display: flex;
            align-items: center;
            gap: .75rem;
            padding: .6rem 1.5rem;
            color: var(--sidebar-text);
            font-size: .875rem;
            font-weight: 500;
            border-radius: 0;
            transition: all .15s;
        }
        #sidebar .nav-link:hover,
        #sidebar .nav-link.active {
            background: rgba(255,255,255,.08);
            color: #fff;
        }
        #sidebar .nav-link.active {
            border-left: 3px solid var(--sidebar-active);
            background: rgba(99,102,241,.2);
        }
        #sidebar .nav-link i { font-size: 1.1rem; min-width: 1.25rem; }

        /* ── Main wrapper ─────────────────────────────── */
        #main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            transition: margin-left .25s ease;
        }

        /* ── Topbar ───────────────────────────────────── */
        #topbar {
            height: var(--topbar-height);
            background: #fff;
            border-bottom: 1px solid #e5e7eb;
            position: sticky;
            top: 0;
            z-index: 999;
            padding: 0 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        #topbar .page-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #111827;
            margin: 0;
        }
        .topbar-right { display: flex; align-items: center; gap: 1rem; }
        .topbar-right .avatar {
            width: 36px; height: 36px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #e5e7eb;
        }

        /* ── Content area ─────────────────────────────── */
        .content-area { padding: 1.75rem; }

        /* ── Stat cards ───────────────────────────────── */
        .stat-card {
            border: none;
            border-radius: 12px;
            padding: 1.25rem 1.5rem;
            background: #fff;
            box-shadow: 0 1px 3px rgba(0,0,0,.07), 0 1px 2px rgba(0,0,0,.04);
            transition: transform .15s, box-shadow .15s;
        }
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,.1);
        }
        .stat-card .stat-icon {
            width: 48px; height: 48px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
        }
        .stat-card .stat-label {
            font-size: .78rem;
            font-weight: 500;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: .04em;
        }
        .stat-card .stat-value {
            font-size: 1.75rem;
            font-weight: 700;
            color: #111827;
            line-height: 1.2;
        }
        .stat-card .stat-change {
            font-size: .75rem;
            font-weight: 500;
        }

        /* ── Cards ────────────────────────────────────── */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,.07);
        }
        .card-header {
            background: #fff;
            border-bottom: 1px solid #f3f4f6;
            padding: 1rem 1.25rem;
            font-weight: 600;
            border-radius: 12px 12px 0 0 !important;
        }

        /* ── Badges ───────────────────────────────────── */
        .badge { font-weight: 500; }

        /* ── Tables ───────────────────────────────────── */
        .table th {
            font-size: .75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .04em;
            color: #6b7280;
            border-bottom: 1px solid #f3f4f6;
        }
        .table td { vertical-align: middle; font-size: .875rem; }

        /* ── Mobile sidebar toggle ────────────────────── */
        @media (max-width: 991.98px) {
            #sidebar { transform: translateX(-100%); }
            #sidebar.show { transform: translateX(0); }
            #main-content { margin-left: 0; }
        }

        /* ── Toast container ──────────────────────────── */
        .toast-container { z-index: 2000; }

        /* ── Loading spinner ──────────────────────────── */
        .btn-loading { position: relative; pointer-events: none; }
        .btn-loading::after {
            content: '';
            position: absolute;
            width: 14px; height: 14px;
            border: 2px solid rgba(255,255,255,.5);
            border-top-color: #fff;
            border-radius: 50%;
            right: 10px; top: 50%;
            transform: translateY(-50%);
            animation: spin .6s linear infinite;
        }
        @keyframes spin { to { transform: translateY(-50%) rotate(360deg); } }
    </style>

    @stack('styles')
</head>
<body>

{{-- ── Sidebar ─────────────────────────────────────── --}}
<nav id="sidebar">
    <div class="sidebar-brand">
        <div class="d-flex align-items-center gap-2">
            <div style="width:36px;height:36px;background:var(--primary);border-radius:8px;display:flex;align-items:center;justify-content:center;">
                <i class="bi bi-whatsapp text-white" style="font-size:1.1rem;"></i>
            </div>
            <div>
                <h5>WS2Order AI</h5>
                <small>WhatsApp → Orders</small>
            </div>
        </div>
    </div>

    <nav class="mt-2 pb-4">
        <div class="nav-section">Main</div>
        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2-fill"></i> Dashboard
        </a>

        <div class="nav-section">Catalog</div>
        <a href="{{ route('products.index') }}" class="nav-link {{ request()->routeIs('products.*') && !request()->routeIs('products.create') ? 'active' : '' }}">
            <i class="bi bi-box-seam-fill"></i> Products
        </a>
        <a href="{{ route('products.create') }}" class="nav-link {{ request()->routeIs('products.create') ? 'active' : '' }}">
            <i class="bi bi-plus-square-fill"></i> Add Product
        </a>
        <a href="{{ route('collections.index') }}" class="nav-link {{ request()->routeIs('collections.*') ? 'active' : '' }}">
            <i class="bi bi-collection-fill"></i> Collections
        </a>

        <div class="nav-section">Orders</div>
        <a href="{{ route('orders.index') }}" class="nav-link {{ request()->routeIs('orders.*') ? 'active' : '' }}">
            <i class="bi bi-bag-fill"></i> Orders
            <span class="badge bg-danger ms-auto" id="pending-badge">–</span>
        </a>
        <a href="{{ route('customers.index') }}" class="nav-link {{ request()->routeIs('customers.*') ? 'active' : '' }}">
            <i class="bi bi-people-fill"></i> Customers
        </a>

        <div class="nav-section">Business</div>
        <a href="{{ route('dealers.index') }}" class="nav-link {{ request()->routeIs('dealers.*') ? 'active' : '' }}">
            <i class="bi bi-shop-window"></i> Dealers
        </a>
        <a href="{{ route('orders.index') }}?status=shipped" class="nav-link {{ request()->is('orders*') && request('status') === 'shipped' ? 'active' : '' }}">
            <i class="bi bi-truck"></i> Tracking
        </a>

        <div class="nav-section">Integrations</div>
        <a href="{{ route('settings.whatsapp') }}" class="nav-link {{ request()->routeIs('settings.whatsapp*') ? 'active' : '' }}">
            <i class="bi bi-whatsapp"></i> WhatsApp
        </a>
        <a href="{{ route('whatsapp.logs') }}" class="nav-link {{ request()->routeIs('whatsapp.logs') ? 'active' : '' }}">
            <i class="bi bi-chat-dots-fill"></i> Automation Logs
        </a>
        <a href="{{ route('settings.google') }}" class="nav-link {{ request()->routeIs('settings.google*') ? 'active' : '' }}">
            <i class="bi bi-table"></i> Google Sheets
        </a>
        <a href="{{ route('settings.ai') }}" class="nav-link {{ request()->routeIs('settings.ai*') ? 'active' : '' }}">
            <i class="bi bi-robot"></i> AI Settings
        </a>

        <div class="nav-section">Analytics</div>
        <a href="{{ route('reports.index') }}" class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
            <i class="bi bi-bar-chart-fill"></i> Reports
        </a>

        <div class="nav-section">Automation</div>
        <a href="{{ route('automation.index') }}" class="nav-link {{ request()->routeIs('automation.*') ? 'active' : '' }}">
            <i class="bi bi-diagram-3-fill"></i> n8n Templates
        </a>

        <div class="nav-section">Settings</div>
        {{-- Settings accordion --}}
        <a class="nav-link d-flex align-items-center justify-content-between"
           data-bs-toggle="collapse" href="#settingsMenu"
           role="button"
           aria-expanded="{{ request()->routeIs('settings.*') ? 'true' : 'false' }}">
            <span><i class="bi bi-gear-fill me-3"></i>Settings</span>
            <i class="bi bi-chevron-down small"></i>
        </a>
        <div class="collapse {{ request()->routeIs('settings.*') ? 'show' : '' }}" id="settingsMenu">
            <a href="{{ route('settings.general') }}" class="nav-link ps-5 py-2 {{ request()->routeIs('settings.general') ? 'active' : '' }}" style="font-size:.82rem;">
                <i class="bi bi-sliders me-2"></i>General
            </a>
            <a href="{{ route('settings.ai') }}" class="nav-link ps-5 py-2 {{ request()->routeIs('settings.ai') ? 'active' : '' }}" style="font-size:.82rem;">
                <i class="bi bi-robot me-2"></i>AI Integration
            </a>
            <a href="{{ route('settings.whatsapp') }}" class="nav-link ps-5 py-2 {{ request()->routeIs('settings.whatsapp') ? 'active' : '' }}" style="font-size:.82rem;">
                <i class="bi bi-whatsapp me-2"></i>WhatsApp
            </a>
            <a href="{{ route('settings.google') }}" class="nav-link ps-5 py-2 {{ request()->routeIs('settings.google') ? 'active' : '' }}" style="font-size:.82rem;">
                <i class="bi bi-google me-2"></i>Google
            </a>
            <a href="{{ route('settings.n8n') }}" class="nav-link ps-5 py-2 {{ request()->routeIs('settings.n8n') ? 'active' : '' }}" style="font-size:.82rem;">
                <i class="bi bi-diagram-3 me-2"></i>n8n
            </a>
            <a href="{{ route('settings.shipping') }}" class="nav-link ps-5 py-2 {{ request()->routeIs('settings.shipping') ? 'active' : '' }}" style="font-size:.82rem;">
                <i class="bi bi-truck me-2"></i>Shipping
            </a>
            <a href="{{ route('settings.system') }}" class="nav-link ps-5 py-2 {{ request()->routeIs('settings.system') ? 'active' : '' }}" style="font-size:.82rem;">
                <i class="bi bi-info-circle me-2"></i>System Info
            </a>
        </div>

        <div class="nav-section">Account</div>
        <a href="{{ route('profile.edit') }}" class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
            <i class="bi bi-person-fill"></i> Profile
        </a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="nav-link w-100 border-0 bg-transparent text-start">
                <i class="bi bi-box-arrow-left"></i> Logout
            </button>
        </form>
    </nav>
</nav>

{{-- ── Main Content ─────────────────────────────────── --}}
<div id="main-content">

    {{-- Topbar --}}
    <div id="topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-sm btn-light d-lg-none" id="sidebarToggle">
                <i class="bi bi-list fs-5"></i>
            </button>
            <h6 class="page-title">@yield('page-title', 'Dashboard')</h6>
        </div>

        <div class="topbar-right">
            {{-- Notifications bell --}}
            <button class="btn btn-sm btn-light position-relative">
                <i class="bi bi-bell fs-5"></i>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:.6rem;">
                    3
                </span>
            </button>

            {{-- User dropdown --}}
            <div class="dropdown">
                <button class="btn btn-sm d-flex align-items-center gap-2 border" data-bs-toggle="dropdown">
                    <img src="{{ auth()->user()->avatar_url }}" class="avatar" alt="avatar">
                    <span class="d-none d-md-inline fw-500 text-dark" style="font-size:.875rem;">
                        {{ auth()->user()->name }}
                    </span>
                    <i class="bi bi-chevron-down small text-muted"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0" style="min-width:200px;">
                    <li>
                        <div class="px-3 py-2 border-bottom">
                            <div class="fw-600 small">{{ auth()->user()->name }}</div>
                            <div class="text-muted" style="font-size:.75rem;">{{ auth()->user()->email }}</div>
                        </div>
                    </li>
                    <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person me-2"></i>Profile</a></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="dropdown-item text-danger"><i class="bi bi-box-arrow-left me-2"></i>Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    {{-- Page Content --}}
    <div class="content-area">
        {{-- Flash Messages --}}
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif
        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @yield('content')
    </div>
</div>

{{-- Toast Container --}}
<div class="toast-container position-fixed bottom-0 end-0 p-3" id="toastContainer"></div>

{{-- Sidebar overlay for mobile --}}
<div id="sidebarOverlay" class="d-none d-lg-none position-fixed w-100 h-100 top-0 start-0" style="background:rgba(0,0,0,.5);z-index:999;" onclick="closeSidebar()"></div>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
    // Sidebar toggle
    document.getElementById('sidebarToggle')?.addEventListener('click', () => {
        document.getElementById('sidebar').classList.toggle('show');
        document.getElementById('sidebarOverlay').classList.toggle('d-none');
    });
    function closeSidebar() {
        document.getElementById('sidebar').classList.remove('show');
        document.getElementById('sidebarOverlay').classList.add('d-none');
    }

    // Toast helper
    function showToast(message, type = 'success') {
        const bg = type === 'success' ? 'bg-success' : type === 'error' ? 'bg-danger' : 'bg-info';
        const icon = type === 'success' ? 'bi-check-circle' : type === 'error' ? 'bi-x-circle' : 'bi-info-circle';
        const id = 'toast_' + Date.now();
        const html = `
            <div id="${id}" class="toast align-items-center text-white ${bg} border-0" role="alert" aria-live="assertive" data-bs-autohide="true" data-bs-delay="4000">
                <div class="d-flex">
                    <div class="toast-body d-flex align-items-center gap-2">
                        <i class="bi ${icon}"></i> ${message}
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            </div>`;
        document.getElementById('toastContainer').insertAdjacentHTML('beforeend', html);
        const el = document.getElementById(id);
        new bootstrap.Toast(el).show();
        el.addEventListener('hidden.bs.toast', () => el.remove());
    }

    // SweetAlert confirm helper
    function confirmDelete(formId, title = 'Are you sure?', text = 'This action cannot be undone.') {
        Swal.fire({
            title, text,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Yes, delete it!'
        }).then(result => {
            if (result.isConfirmed) document.getElementById(formId).submit();
        });
    }
</script>

@stack('scripts')
</body>
</html>

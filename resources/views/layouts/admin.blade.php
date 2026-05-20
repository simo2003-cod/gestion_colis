<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — CashColis</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        :root {
            --cc-white: #ffffff;
            --cc-bg: #f6f7fb;
            --cc-bg-elevated: #fafbfe;
            --cc-surface: #ffffff;
            --cc-border: #e9ecf2;
            --cc-border-strong: #dfe3eb;
            --cc-text: #0f172a;
            --cc-text-soft: #334155;
            --cc-muted: #64748b;
            --cc-muted-2: #94a3b8;
            --cc-orange: #f97316;
            --cc-orange-hover: #ea580c;
            --cc-orange-soft: rgba(249, 115, 22, 0.12);
            --cc-orange-ring: rgba(249, 115, 22, 0.22);
            --cc-sidebar-w: 268px;
            --cc-sidebar-w-collapsed: 84px;
            --cc-radius: 16px;
            --cc-radius-sm: 12px;
            --cc-radius-xs: 10px;
            --cc-shadow-xs: 0 1px 2px rgba(15, 23, 42, 0.04);
            --cc-shadow-sm: 0 4px 14px rgba(15, 23, 42, 0.06);
            --cc-shadow-md: 0 12px 40px rgba(15, 23, 42, 0.08);
            --cc-shadow-lg: 0 24px 60px rgba(15, 23, 42, 0.1);
            --cc-transition: 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            --cc-font: "Plus Jakarta Sans", system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        }

        *, *::before, *::after { box-sizing: border-box; }

        body {
            font-family: var(--cc-font);
            background: var(--cc-bg);
            background-image:
                radial-gradient(1200px 600px at 10% -10%, rgba(249, 115, 22, 0.06), transparent 55%),
                radial-gradient(900px 500px at 100% 0%, rgba(99, 102, 241, 0.04), transparent 50%);
            color: var(--cc-text);
            min-height: 100vh;
            letter-spacing: -0.01em;
            -webkit-font-smoothing: antialiased;
        }

        h1, h2, h3, h4, h5, h6, .cc-display {
            letter-spacing: -0.02em;
        }

        .cc-sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.35);
            backdrop-filter: blur(2px);
            z-index: 1035;
        }
        .cc-sidebar-backdrop.show { display: block; }

        .cc-sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: var(--cc-sidebar-w);
            background: linear-gradient(180deg, #ffffff 0%, #fafbfe 100%);
            border-right: 1px solid var(--cc-border);
            z-index: 1040;
            display: flex;
            flex-direction: column;
            box-shadow: var(--cc-shadow-sm);
            transition: width var(--cc-transition), transform var(--cc-transition);
        }

        body.cc-sidebar-collapsed .cc-sidebar {
            width: var(--cc-sidebar-w-collapsed);
        }

        .cc-brand {
            padding: 1.25rem 1.1rem 1.35rem;
            border-bottom: 1px solid var(--cc-border);
        }

        .cc-brand-badge {
            width: 44px;
            height: 44px;
            border-radius: 14px;
            background: linear-gradient(145deg, #fb923c 0%, var(--cc-orange) 45%, var(--cc-orange-hover) 100%);
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            box-shadow: 0 10px 28px rgba(249, 115, 22, 0.28);
            transition: transform var(--cc-transition), box-shadow var(--cc-transition);
        }
        .cc-brand-badge:hover {
            transform: translateY(-1px);
            box-shadow: 0 14px 34px rgba(249, 115, 22, 0.35);
        }

        .cc-brand-title {
            font-weight: 700;
            font-size: 1.05rem;
            color: var(--cc-text);
            line-height: 1.2;
        }
        .cc-brand-sub {
            font-size: 0.75rem;
            color: var(--cc-muted);
            font-weight: 500;
        }

        body.cc-sidebar-collapsed .cc-brand-text,
        body.cc-sidebar-collapsed .cc-nav-label,
        body.cc-sidebar-collapsed .cc-sidebar-foot span,
        body.cc-sidebar-collapsed .cc-sidebar-collapse-label {
            opacity: 0;
            width: 0;
            overflow: hidden;
            white-space: nowrap;
            pointer-events: none;
        }

        .cc-nav {
            padding: 0.75rem 0.65rem;
            gap: 0.2rem;
        }

        .cc-nav .nav-link {
            color: var(--cc-text-soft);
            border-radius: var(--cc-radius-sm);
            margin: 0.1rem 0;
            padding: 0.7rem 0.85rem;
            font-weight: 600;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            border: 1px solid transparent;
            transition: background var(--cc-transition), color var(--cc-transition), border-color var(--cc-transition), transform var(--cc-transition), box-shadow var(--cc-transition);
        }
        .cc-nav .nav-link i {
            width: 1.25rem;
            text-align: center;
            color: var(--cc-muted-2);
            transition: color var(--cc-transition);
        }
        .cc-nav .nav-link:hover {
            background: var(--cc-bg);
            color: var(--cc-text);
            transform: translateX(2px);
        }
        .cc-nav .nav-link:hover i { color: var(--cc-orange); }

        .cc-nav .nav-link.active {
            background: linear-gradient(135deg, rgba(255, 247, 237, 0.95), #fff);
            color: var(--cc-orange-hover);
            border-color: rgba(249, 115, 22, 0.18);
            box-shadow: var(--cc-shadow-xs);
        }
        .cc-nav .nav-link.active i {
            color: var(--cc-orange);
        }

        body.cc-sidebar-collapsed .cc-nav .nav-link {
            justify-content: center;
            padding-left: 0.65rem;
            padding-right: 0.65rem;
        }

        .cc-sidebar-foot {
            margin-top: auto;
            padding: 1rem;
            border-top: 1px solid var(--cc-border);
            font-size: 0.75rem;
            color: var(--cc-muted);
        }

        .cc-sidebar-collapse-btn {
            width: 100%;
            border: 1px dashed var(--cc-border-strong);
            background: var(--cc-bg-elevated);
            color: var(--cc-muted);
            border-radius: var(--cc-radius-sm);
            padding: 0.5rem 0.65rem;
            font-size: 0.8rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            transition: background var(--cc-transition), color var(--cc-transition), border-color var(--cc-transition);
        }
        .cc-sidebar-collapse-btn:hover {
            background: #fff;
            color: var(--cc-text);
            border-color: var(--cc-border);
        }

        .cc-main-wrap {
            margin-left: var(--cc-sidebar-w);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left var(--cc-transition);
        }
        body.cc-sidebar-collapsed .cc-main-wrap {
            margin-left: var(--cc-sidebar-w-collapsed);
        }

        .cc-topbar {
            background: rgba(255, 255, 255, 0.72);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--cc-border);
            padding: 0.9rem 1.75rem;
            position: sticky;
            top: 0;
            z-index: 1030;
            box-shadow: 0 1px 0 rgba(255, 255, 255, 0.8) inset;
        }

        .cc-page-title {
            font-size: 1.35rem;
            font-weight: 700;
            color: var(--cc-text);
            line-height: 1.2;
        }
        .cc-page-sub {
            font-size: 0.875rem;
            color: var(--cc-muted);
            font-weight: 500;
            margin-top: 0.15rem;
        }

        .cc-content {
            padding: 1.75rem;
            flex: 1;
            max-width: 1440px;
            width: 100%;
            margin: 0 auto;
        }

        .cc-card {
            background: var(--cc-surface);
            border: 1px solid var(--cc-border);
            border-radius: var(--cc-radius);
            box-shadow: var(--cc-shadow-sm);
            transition: box-shadow var(--cc-transition), border-color var(--cc-transition), transform var(--cc-transition);
        }
        .cc-card:hover {
            box-shadow: 0 14px 36px rgba(15, 23, 42, 0.07);
            border-color: #e6eaf2;
        }

        .cc-card .card-header {
            background: transparent;
            border-bottom: 1px solid var(--cc-border);
            font-weight: 700;
            font-size: 0.95rem;
            color: var(--cc-text);
            padding: 1rem 1.25rem;
        }
        .cc-card .card-body { padding: 1.25rem; }
        .cc-card .card-footer {
            background: transparent !important;
            border-top: 1px solid var(--cc-border) !important;
            padding: 1rem 1.25rem;
        }

        .cc-alert {
            border-radius: var(--cc-radius-sm);
            border: 1px solid rgba(34, 197, 94, 0.25);
            background: linear-gradient(135deg, rgba(240, 253, 244, 0.95), #fff);
            color: #14532d;
            box-shadow: var(--cc-shadow-xs);
        }

        .btn-cc-primary {
            --bs-btn-color: #fff;
            --bs-btn-bg: var(--cc-orange);
            --bs-btn-border-color: var(--cc-orange);
            --bs-btn-hover-bg: var(--cc-orange-hover);
            --bs-btn-hover-border-color: var(--cc-orange-hover);
            --bs-btn-focus-shadow-rgb: 249, 115, 22;
            --bs-btn-active-bg: var(--cc-orange-hover);
            --bs-btn-active-border-color: var(--cc-orange-hover);
            font-weight: 600;
            border-radius: var(--cc-radius-sm);
            padding: 0.55rem 1.1rem;
            box-shadow: 0 6px 18px rgba(249, 115, 22, 0.22);
            transition: transform var(--cc-transition), box-shadow var(--cc-transition), background var(--cc-transition);
        }
        .btn-cc-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 26px rgba(249, 115, 22, 0.28);
        }
        .btn-cc-primary:active { transform: translateY(0); }

        .btn-cc-ghost {
            border-radius: var(--cc-radius-sm);
            font-weight: 600;
            border: 1px solid var(--cc-border);
            background: #fff;
            color: var(--cc-text-soft);
            transition: background var(--cc-transition), border-color var(--cc-transition), color var(--cc-transition), transform var(--cc-transition);
        }
        .btn-cc-ghost:hover {
            background: var(--cc-bg);
            border-color: var(--cc-border-strong);
            color: var(--cc-text);
        }

        .cc-chip-time {
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--cc-muted);
            background: var(--cc-bg);
            border: 1px solid var(--cc-border);
            border-radius: 999px;
            padding: 0.4rem 0.85rem;
        }

        .cc-user-btn {
            border-radius: var(--cc-radius-sm);
            border: 1px solid var(--cc-border);
            background: #fff;
            font-weight: 600;
            color: var(--cc-text-soft);
            padding: 0.35rem 0.65rem 0.35rem 0.35rem;
            transition: box-shadow var(--cc-transition), border-color var(--cc-transition), transform var(--cc-transition);
        }
        .cc-user-btn:hover {
            border-color: var(--cc-border-strong);
            box-shadow: var(--cc-shadow-xs);
        }

        .cc-avatar {
            width: 36px;
            height: 36px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--cc-orange-soft), #fff);
            color: var(--cc-orange-hover);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(249, 115, 22, 0.15);
        }

        .dropdown-menu {
            border-radius: var(--cc-radius-sm);
            border: 1px solid var(--cc-border);
            box-shadow: var(--cc-shadow-md);
            padding: 0.5rem;
        }

        .form-control, .form-select {
            border-radius: var(--cc-radius-sm);
            border-color: var(--cc-border);
            font-weight: 500;
            padding: 0.65rem 0.85rem;
        }
        .form-control:focus, .form-select:focus {
            border-color: rgba(249, 115, 22, 0.45);
            box-shadow: 0 0 0 4px var(--cc-orange-ring);
        }

        .form-floating > .form-control,
        .form-floating > .form-select {
            border-radius: var(--cc-radius-sm);
        }
        .form-floating > label {
            color: var(--cc-muted);
            font-weight: 500;
        }
        .form-floating > .form-control:focus ~ label,
        .form-floating > .form-control:not(:placeholder-shown) ~ label,
        .form-floating > .form-select ~ label {
            color: var(--cc-muted);
        }

        .cc-field-hint {
            font-size: 0.78rem;
            color: var(--cc-muted);
            margin-top: 0.35rem;
        }

        .cc-invalid.form-control,
        .cc-invalid.form-select,
        .was-validated .form-control:invalid,
        .was-validated .form-select:invalid {
            border-color: #f87171;
        }
        .invalid-feedback {
            font-weight: 500;
            font-size: 0.8rem;
        }

        .cc-table-shell {
            border-radius: calc(var(--cc-radius) - 2px);
            overflow: hidden;
            border: 1px solid var(--cc-border);
        }
        .cc-table-shell .table { margin-bottom: 0; }
        .cc-table thead th {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--cc-muted);
            font-weight: 700;
            background: var(--cc-bg-elevated) !important;
            border-bottom: 1px solid var(--cc-border) !important;
            padding-top: 0.95rem;
            padding-bottom: 0.95rem;
            white-space: nowrap;
        }
        .cc-table tbody td {
            padding-top: 0.95rem;
            padding-bottom: 0.95rem;
            vertical-align: middle;
            border-color: #f1f3f8 !important;
        }
        .cc-table tbody tr {
            transition: background var(--cc-transition);
        }
        .cc-table tbody tr:hover {
            background: rgba(249, 115, 22, 0.03);
        }

        .cc-link {
            color: var(--cc-text);
            font-weight: 600;
            text-decoration: none;
            border-bottom: 1px solid transparent;
            transition: color var(--cc-transition), border-color var(--cc-transition);
        }
        .cc-link:hover {
            color: var(--cc-orange-hover);
            border-bottom-color: rgba(249, 115, 22, 0.35);
        }

        .cc-btn-icon {
            width: 36px;
            height: 36px;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 11px;
            border: 1px solid var(--cc-border);
            background: #fff;
            color: var(--cc-muted);
            transition: background var(--cc-transition), color var(--cc-transition), border-color var(--cc-transition), transform var(--cc-transition), box-shadow var(--cc-transition);
        }
        .cc-btn-icon:hover {
            background: var(--cc-bg);
            color: var(--cc-text);
            border-color: var(--cc-border-strong);
            transform: translateY(-1px);
            box-shadow: var(--cc-shadow-xs);
        }
        .cc-btn-icon.cc-btn-icon--danger:hover {
            background: #fef2f2;
            color: #b91c1c;
            border-color: #fecaca;
        }

        .cc-filter-bar {
            background: var(--cc-surface);
            border: 1px solid var(--cc-border);
            border-radius: var(--cc-radius);
            box-shadow: var(--cc-shadow-sm);
            padding: 1.1rem 1.25rem;
        }

        .cc-search .input-group-text {
            background: var(--cc-bg);
            border-color: var(--cc-border);
            color: var(--cc-muted);
            border-radius: var(--cc-radius-sm) 0 0 var(--cc-radius-sm);
        }
        .cc-search .form-control {
            border-left: 0;
            border-radius: 0 var(--cc-radius-sm) var(--cc-radius-sm) 0;
        }
        .cc-search .form-control:focus {
            border-color: var(--cc-border);
            box-shadow: none;
        }
        .cc-search:focus-within .input-group-text {
            border-color: rgba(249, 115, 22, 0.45);
            color: var(--cc-orange);
        }
        .cc-search:focus-within .form-control {
            border-color: rgba(249, 115, 22, 0.45);
            box-shadow: 0 0 0 4px var(--cc-orange-ring);
        }

        .pagination {
            gap: 0.35rem;
            margin-bottom: 0;
        }
        .pagination .page-link {
            border-radius: 10px !important;
            border: 1px solid var(--cc-border);
            color: var(--cc-text-soft);
            font-weight: 600;
            font-size: 0.875rem;
            padding: 0.4rem 0.85rem;
            margin: 0;
            transition: background var(--cc-transition), color var(--cc-transition), border-color var(--cc-transition), transform var(--cc-transition);
        }
        .pagination .page-link:hover {
            background: var(--cc-bg);
            border-color: var(--cc-border-strong);
            transform: translateY(-1px);
        }
        .pagination .page-item.active .page-link {
            background: linear-gradient(135deg, #fb923c, var(--cc-orange));
            border-color: transparent;
            color: #fff;
            box-shadow: 0 8px 20px rgba(249, 115, 22, 0.25);
        }
        .pagination .page-item.disabled .page-link {
            opacity: 0.45;
        }

        .modal-content {
            border-radius: var(--cc-radius);
            border: 1px solid var(--cc-border);
            box-shadow: var(--cc-shadow-lg);
        }
        .modal-header {
            border-bottom-color: var(--cc-border);
            padding: 1.1rem 1.25rem;
        }
        .modal-footer {
            border-top-color: var(--cc-border);
            padding: 1rem 1.25rem;
        }

        @media (max-width: 991.98px) {
            .cc-sidebar {
                transform: translateX(-100%);
            }
            .cc-sidebar.show {
                transform: translateX(0);
            }
            .cc-main-wrap {
                margin-left: 0 !important;
            }
            body.cc-sidebar-collapsed .cc-main-wrap {
                margin-left: 0 !important;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="cc-sidebar-backdrop" id="ccSidebarBackdrop" aria-hidden="true"></div>

    <aside class="cc-sidebar" id="ccSidebar">
        <div class="cc-brand d-flex align-items-center gap-3">
            <span class="cc-brand-badge flex-shrink-0"><i class="fa-solid fa-box-open"></i></span>
            <div class="cc-brand-text overflow-hidden">
                <div class="cc-brand-title">CashColis</div>
                <div class="cc-brand-sub">Logistics control</div>
            </div>
        </div>
        <nav class="nav flex-column cc-nav flex-grow-1">
            <a class="nav-link @if(request()->routeIs('admin.dashboard')) active @endif" href="{{ route('admin.dashboard') }}">
                <i class="fa-solid fa-chart-pie fa-fw"></i><span class="cc-nav-label">Dashboard</span>
            </a>
            <a class="nav-link @if(request()->routeIs('admin.parcels.*')) active @endif" href="{{ route('admin.parcels.index') }}">
                <i class="fa-solid fa-cubes fa-fw"></i><span class="cc-nav-label">Parcels</span>
            </a>
            <a class="nav-link @if(request()->routeIs('admin.clients.*')) active @endif" href="{{ route('admin.clients.index') }}">
                <i class="fa-solid fa-address-book fa-fw"></i><span class="cc-nav-label">Clients</span>
            </a>
        </nav>
        <div class="cc-sidebar-foot">
            <button type="button" class="cc-sidebar-collapse-btn d-none d-lg-flex" id="ccSidebarCollapse" title="Collapse sidebar">
                <i class="fa-solid fa-angles-left" id="ccSidebarCollapseIcon"></i>
                <span class="cc-sidebar-collapse-label">Collapse</span>
            </button>
            <div class="mt-2 d-lg-none"></div>
            <div class="mt-2 small d-flex align-items-center gap-2">
                <i class="fa-solid fa-shield-halved text-warning"></i>
                <span>Demo workspace</span>
            </div>
        </div>
    </aside>

    <div class="cc-main-wrap">
        <header class="cc-topbar d-flex align-items-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-3 min-w-0">
                <button class="btn btn-cc-ghost d-lg-none flex-shrink-0" type="button" id="ccSidebarToggle" aria-label="Open menu">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <div class="min-w-0">
                    <div class="cc-page-title text-truncate">@yield('heading', 'Overview')</div>
                    <div class="cc-page-sub text-truncate">@yield('subheading')</div>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2 flex-shrink-0">
                <span class="cc-chip-time d-none d-sm-inline-flex align-items-center">
                    <i class="fa-regular fa-clock me-2 opacity-75"></i>{{ now()->format('D, M j · H:i') }}
                </span>
                <div class="dropdown">
                    <button class="btn cc-user-btn dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="cc-avatar"><i class="fa-solid fa-user"></i></span>
                        <span class="d-none d-md-inline small">Operations</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><span class="dropdown-item-text small text-muted px-3 py-2">CashColis admin</span></li>
                    </ul>
                </div>
            </div>
        </header>

        <main class="cc-content">
            @if (session('success'))
                <div class="alert cc-alert mb-4 d-flex align-items-center gap-2" role="alert">
                    <i class="fa-solid fa-circle-check text-success"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <div class="modal fade" id="ccDeleteModal" tabindex="-1" aria-labelledby="ccDeleteModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="ccDeleteModalLabel">Delete parcel</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-secondary">
                    This action cannot be undone. The parcel and its tracking history will be removed from the dashboard.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-cc-ghost" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger fw-semibold px-3" id="ccDeleteConfirm">
                        <i class="fa-regular fa-trash-can me-2"></i>Delete
                    </button>
                </div>
            </div>
        </div>
    </div>
    <form id="ccDeleteForm" method="post" class="d-none">
        @csrf
        @method('DELETE')
    </form>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script>
        (function () {
            const sidebar = document.getElementById('ccSidebar');
            const backdrop = document.getElementById('ccSidebarBackdrop');
            const toggle = document.getElementById('ccSidebarToggle');

            function closeMobileSidebar() {
                sidebar?.classList.remove('show');
                backdrop?.classList.remove('show');
            }

            toggle?.addEventListener('click', function () {
                sidebar?.classList.toggle('show');
                backdrop?.classList.toggle('show');
            });
            backdrop?.addEventListener('click', closeMobileSidebar);

            const collapseBtn = document.getElementById('ccSidebarCollapse');
            const collapseIcon = document.getElementById('ccSidebarCollapseIcon');

            function applySidebarCollapsed(isCollapsed) {
                document.body.classList.toggle('cc-sidebar-collapsed', isCollapsed);
                if (collapseIcon) {
                    collapseIcon.classList.toggle('fa-angles-left', !isCollapsed);
                    collapseIcon.classList.toggle('fa-angles-right', isCollapsed);
                }
                try {
                    localStorage.setItem('ccSidebarCollapsed', isCollapsed ? '1' : '0');
                } catch (e) { /* ignore */ }
            }

            if (localStorage.getItem('ccSidebarCollapsed') === '1') {
                applySidebarCollapsed(true);
            }

            collapseBtn?.addEventListener('click', function () {
                applySidebarCollapsed(!document.body.classList.contains('cc-sidebar-collapsed'));
            });

            const deleteModalEl = document.getElementById('ccDeleteModal');
            const deleteForm = document.getElementById('ccDeleteForm');
            const deleteConfirm = document.getElementById('ccDeleteConfirm');
            let deleteModal = null;

            if (deleteModalEl && typeof bootstrap !== 'undefined') {
                deleteModal = new bootstrap.Modal(deleteModalEl);
            }

            document.querySelectorAll('[data-cc-delete]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const url = btn.getAttribute('data-cc-delete');
                    if (!url || !deleteForm || !deleteModal) return;
                    deleteForm.setAttribute('action', url);
                    deleteModal.show();
                });
            });

            deleteConfirm?.addEventListener('click', function () {
                deleteForm?.submit();
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>

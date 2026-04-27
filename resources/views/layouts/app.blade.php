<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salon POS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-w: 220px;
            --accent: #be185d;
            --accent-hover: #9d174d;
            --bg: #fdf2f8;
            --border: #f3e8f0;
            --card-radius: 12px;
        }

        *, *::before, *::after { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: 'Segoe UI', system-ui, sans-serif;
            background: var(--bg);
            color: #1a1a2e;
            display: flex;
            min-height: 100vh;
        }

        /* ── Sidebar ── */
        .sidebar {
            width: var(--sidebar-w);
            min-height: 100vh;
            background: #fff;
            position: fixed;
            top: 0; left: 0;
            display: flex;
            flex-direction: column;
            border-right: 1px solid var(--border);
            z-index: 100;
        }

        .sidebar-brand {
            display: flex; align-items: center; gap: 10px;
            padding: 22px 18px 18px;
            border-bottom: 1px solid var(--border);
        }

        .sidebar-brand-icon {
            width: 36px; height: 36px;
            background: var(--accent);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: 1rem;
        }

        .sidebar-brand-name {
            font-size: 1rem; font-weight: 700; color: #1a1a2e;
        }

        .sidebar-nav {
            flex: 1; padding: 14px 10px;
            display: flex; flex-direction: column; gap: 2px;
        }

        .sidebar-nav a {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 12px; border-radius: 8px;
            color: #64748b; text-decoration: none;
            font-size: 0.875rem; font-weight: 500;
            transition: background 0.15s, color 0.15s;
        }

        .sidebar-nav a i { width: 16px; text-align: center; font-size: 0.82rem; }

        .sidebar-nav a:hover { background: #fdf2f8; color: var(--accent); }

        .sidebar-nav a.active {
            background: #fce7f3; color: var(--accent); font-weight: 600;
        }

        .sidebar-footer {
            padding: 12px 10px 18px;
            border-top: 1px solid var(--border);
        }

        .sidebar-footer a {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 12px; border-radius: 8px;
            color: #ef4444; text-decoration: none;
            font-size: 0.875rem; font-weight: 500;
            transition: background 0.15s;
        }

        .sidebar-footer a:hover { background: #fee2e2; }

        /* ── Main ── */
        .main-wrapper { margin-left: var(--sidebar-w); flex: 1; min-height: 100vh; }
        .main-content { padding: 30px 36px; max-width: 100%; }

        /* ── Cards ── */
        .card {
            border: 1px solid var(--border) !important;
            border-radius: var(--card-radius) !important;
            background: #fff;
        }

        /* ── Buttons ── */
        .btn-primary-custom {
            background: var(--accent); color: #fff; border: none;
            border-radius: 8px; font-weight: 600; font-size: 0.875rem;
            padding: 8px 18px; display: inline-flex; align-items: center; gap: 6px;
            cursor: pointer; transition: background 0.15s, transform 0.1s;
        }
        .btn-primary-custom:hover { background: var(--accent-hover); color: #fff; transform: translateY(-1px); }

        .btn-outline-custom {
            background: #fff; color: #374151;
            border: 1.5px solid var(--border); border-radius: 8px;
            font-weight: 500; font-size: 0.875rem; padding: 7px 16px;
            display: inline-flex; align-items: center; gap: 6px;
            cursor: pointer; transition: all 0.15s;
        }
        .btn-outline-custom:hover { border-color: var(--accent); color: var(--accent); }

        /* ── Tables ── */
        .table-custom { font-size: 0.875rem; margin: 0; width: 100%; }

        .table-custom thead th {
            font-size: 0.7rem; font-weight: 700; letter-spacing: 0.07em;
            text-transform: uppercase; color: #9ca3af;
            border-bottom: 1px solid var(--border);
            padding: 11px 16px; background: transparent; white-space: nowrap;
        }

        .table-custom tbody td {
            padding: 13px 16px; border-bottom: 1px solid #fdf2f8;
            vertical-align: middle; color: #1f2937;
        }

        .table-custom tbody tr:last-child td { border-bottom: none; }
        .table-custom tbody tr:hover td { background: #fffbfd; }

        /* ── Forms ── */
        .form-control, .form-select {
            border: 1.5px solid var(--border); border-radius: 8px;
            font-size: 0.875rem; padding: 8px 12px; color: #1f2937;
            transition: border-color 0.15s, box-shadow 0.15s;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(190,24,93,0.08);
            outline: none;
        }
        .form-label { font-size: 0.8rem; font-weight: 600; color: #374151; margin-bottom: 5px; }

        /* ── Modals ── */
        .modal-content { border-radius: 14px !important; border: none !important; box-shadow: 0 20px 60px rgba(0,0,0,0.12); }
        .modal-header { padding: 22px 24px 0; border-bottom: none; }
        .modal-body { padding: 18px 24px; }
        .modal-footer { padding: 0 24px 22px; border-top: none; }

        /* ── Alerts ── */
        .alert { border-radius: 10px !important; border: none; font-size: 0.875rem; }

        .rounded-4 { border-radius: 12px !important; }
        .text-muted { color: #64748b !important; }
        .text-accent { color: var(--accent) !important; }
    </style>
</head>
<body>

<aside class="sidebar">
    <div class="sidebar-brand">
        <div class="sidebar-brand-icon"><i class="fas fa-spa"></i></div>
        <span class="sidebar-brand-name">Salon POS</span>
    </div>

    <nav class="sidebar-nav">
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="fas fa-th-large"></i> Dashboard
        </a>
        <a href="{{ route('services.index') }}" class="{{ request()->routeIs('services.*') ? 'active' : '' }}">
            <i class="fas fa-hand-sparkles"></i> Services
        </a>
        <a href="{{ route('appointments.index') }}" class="{{ request()->routeIs('appointments.*') ? 'active' : '' }}">
            <i class="fas fa-calendar-check"></i> Appointments
        </a>
        <a href="{{ route('payments.index') }}" class="{{ request()->routeIs('payments.*') ? 'active' : '' }}">
            <i class="fas fa-credit-card"></i> Payments
        </a>
    </nav>

    <div class="sidebar-footer">
        <a href="{{ route('logout') }}"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="fas fa-sign-out-alt"></i> Sign Out
        </a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
    </div>
</aside>

<div class="main-wrapper">
    <main class="main-content">
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-3 py-2 px-3">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert"></button>
        </div>
        @endif
        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-3 py-2 px-3">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert"></button>
        </div>
        @endif
        @yield('content')
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
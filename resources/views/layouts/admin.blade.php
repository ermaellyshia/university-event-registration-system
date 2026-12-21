<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') | UniEvent Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'DM Sans', Arial, sans-serif; background: #f4f6fa; color: #0f172a; }
        .layout { display: flex; min-height: 100vh; }

        /* ---------- Sidebar ---------- */
        .sidebar { width: 270px; background: #0d1830; color: #cbd5e1; display: flex; flex-direction: column; padding: 28px 22px; position: fixed; top: 0; bottom: 0; }
        .brand { display: flex; align-items: center; gap: 12px; margin-bottom: 8px; padding-left: 6px; }
        .brand-icon { width: 42px; height: 42px; border-radius: 10px; background: linear-gradient(145deg, #3b82f6, #1e40af); display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 14px rgba(59,130,246,.35); }
        .brand-name { color: #fff; font-size: 22px; font-weight: 700; }
        .role-tag { display: inline-block; margin: 0 0 36px 60px; font-size: 11px; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase; color: #93c5fd; }
        .nav a { display: flex; align-items: center; gap: 14px; padding: 13px 18px; border-radius: 10px; color: #cbd5e1; text-decoration: none; font-weight: 600; font-size: 15px; margin-bottom: 8px; }
        .nav a:hover { background: rgba(255,255,255,.06); color: #fff; }
        .nav a.active { background: #3561e0; color: #fff; }
        .nav svg { width: 20px; height: 20px; flex-shrink: 0; }
        .logout { margin-top: auto; }
        .logout button { display: flex; align-items: center; gap: 14px; background: none; border: none; color: #cbd5e1; font: inherit; font-weight: 600; font-size: 15px; padding: 13px 18px; cursor: pointer; width: 100%; border-radius: 10px; }
        .logout button:hover { background: rgba(255,255,255,.06); color: #fff; }

        /* ---------- Kandungan ---------- */
        .main { margin-left: 270px; flex: 1; padding: 48px 60px; }
        .eyebrow { color: #3561e0; font-size: 13px; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; }
        .page-title { font-size: 40px; font-weight: 700; letter-spacing: -1px; margin: 10px 0 8px; }
        .page-sub { color: #64748b; font-size: 16px; margin-bottom: 28px; }
        .card { background: #fff; border-radius: 18px; padding: 30px; box-shadow: 0 1px 3px rgba(15,23,42,.06); }

        /* ---------- Jadual ---------- */
        .table-card { background: #fff; border-radius: 18px; box-shadow: 0 1px 3px rgba(15,23,42,.06); overflow: hidden; max-width: 1200px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8fafc; color: #64748b; font-size: 12px; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; text-align: left; padding: 15px 20px; }
        td { padding: 16px 20px; border-top: 1px solid #f1f5f9; font-size: 15px; vertical-align: middle; }
        .muted { color: #64748b; font-size: 14px; }
        .empty { padding: 50px; text-align: center; color: #64748b; }

        /* ---------- Lencana & butang ---------- */
        .badge { display: inline-block; padding: 5px 12px; border-radius: 999px; font-size: 13px; font-weight: 700; }
        .badge-Pending  { background: #fef3c7; color: #92400e; }
        .badge-Approved { background: #dcfce7; color: #166534; }
        .badge-Rejected { background: #fee2e2; color: #991b1b; }
        .btn { display: inline-block; padding: 9px 16px; border-radius: 8px; font: inherit; font-size: 14px; font-weight: 700; text-decoration: none; border: none; cursor: pointer; }
        .btn-primary { background: #3561e0; color: #fff; }
        .btn-primary:hover { background: #2b51c4; }
        .btn-light { background: #eef2ff; color: #3561e0; }
        .btn-light:hover { background: #e0e7ff; }

        /* ---------- Mesej ---------- */
        .alert { padding: 14px 18px; border-radius: 10px; margin-bottom: 20px; font-weight: 500; max-width: 1200px; }
        .alert-success { background: #dcfce7; color: #166534; }
        .alert-error { background: #fee2e2; color: #991b1b; }

        /* ---------- Pagination (pagination::default) ---------- */
        .pager { margin-top: 18px; max-width: 1200px; }
        .pagination { display: flex; gap: 6px; list-style: none; }
        .pagination li > a, .pagination li > span { display: block; padding: 8px 13px; border-radius: 8px; background: #fff; color: #334155; text-decoration: none; font-size: 14px; font-weight: 600; box-shadow: 0 1px 2px rgba(15,23,42,.06); }
        .pagination li.active > span { background: #3561e0; color: #fff; }
        .pagination li.disabled > span { color: #cbd5e1; }
    </style>
    @stack('styles')
</head>
<body>
<div class="layout">
    <aside class="sidebar">
        <div class="brand">
            <div class="brand-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 2l8 3v6c0 5-3.5 9-8 11-4.5-2-8-6-8-11V5l8-3z"/>
                    <path d="M7.5 10.5L12 8.5l4.5 2-4.5 2-4.5-2z"/>
                    <path d="M9.5 11.8v2.2c1.5 1 3.5 1 5 0v-2.2"/>
                </svg>
            </div>
            <span class="brand-name">UniEvent</span>
        </div>
        <span class="role-tag">Administrator</span>

        <nav class="nav">
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5v-6H9v6H4a1 1 0 01-1-1v-9.5z"/></svg>
                Dashboard
            </a>
            <a href="{{ route('admin.registrations.index') }}" class="{{ request()->routeIs('admin.registrations.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11l3 3 8-8"/><path d="M20 12v7a2 2 0 01-2 2H6a2 2 0 01-2-2V5a2 2 0 012-2h9"/></svg>
                Manage Registrations
            </a>
            <a href="{{ route('admin.history') }}" class="{{ request()->routeIs('admin.history') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 109-9 9.7 9.7 0 00-6.7 2.8L3 8"/><path d="M3 3v5h5M12 7v5l3 2"/></svg>
                Registration History
            </a>
            <a href="{{ route('admin.reports.monthly') }}" class="{{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><path d="M7 15l4-4 3 3 5-6"/></svg>
                Monthly Report
            </a>
        </nav>

        <form action="{{ route('logout') }}" method="POST" class="logout">
            @csrf
            <button type="submit">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 17l5-5-5-5M15 12H3M14 3h5a2 2 0 012 2v14a2 2 0 01-2 2h-5"/></svg>
                Logout
            </button>
        </form>
    </aside>

    <main class="main">
        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        @if ($errors->has('registration'))
            <div class="alert alert-error">{{ $errors->first('registration') }}</div>
        @endif

        @yield('content')
    </main>
</div>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Student') | UniEvent</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'DM Sans', Arial, sans-serif; background: #f4f6fa; color: #0f172a; }
        .layout { display: flex; min-height: 100vh; }

        /* ---------- Sidebar ---------- */
        .sidebar { width: 270px; background: #0d1830; color: #cbd5e1; display: flex; flex-direction: column; padding: 28px 22px; position: fixed; top: 0; bottom: 0; }
        .brand { display: flex; align-items: center; gap: 12px; margin-bottom: 44px; padding-left: 6px; }
        .brand-icon { width: 42px; height: 42px; border-radius: 10px; background: linear-gradient(145deg, #3b82f6, #1e40af); display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 14px rgba(59,130,246,.35); }
        .brand-name { color: #fff; font-size: 22px; font-weight: 700; }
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
        .card { background: #fff; border-radius: 18px; padding: 34px; box-shadow: 0 1px 3px rgba(15,23,42,.06); max-width: 900px; }

        /* ---------- Borang ---------- */
        .field { margin-bottom: 22px; }
        .row { display: grid; grid-template-columns: 1fr 1fr; gap: 22px; }
        label { display: block; font-weight: 600; font-size: 15px; margin-bottom: 10px; }
        input, textarea { width: 100%; padding: 15px 18px; border: 1px solid #e2e8f0; border-radius: 10px; font: inherit; font-size: 15px; color: #0f172a; background: #fff; }
        input:focus, textarea:focus { outline: none; border-color: #3561e0; box-shadow: 0 0 0 3px rgba(53,97,224,.15); }
        input::placeholder, textarea::placeholder { color: #94a3b8; }
        textarea { min-height: 150px; resize: vertical; }
        .error { color: #dc2626; font-size: 13px; margin-top: 6px; }
        .btn-submit { width: 100%; padding: 16px; background: #3561e0; color: #fff; border: none; border-radius: 10px; font: inherit; font-weight: 700; font-size: 16px; cursor: pointer; box-shadow: 0 6px 16px rgba(53,97,224,.3); }
        .btn-submit:hover { background: #2b51c4; }

        /* ---------- Mesej ---------- */
        .alert { padding: 14px 18px; border-radius: 10px; margin-bottom: 20px; font-weight: 500; max-width: 900px; }
        .alert-success { background: #dcfce7; color: #166534; }
        .alert-error { background: #fee2e2; color: #991b1b; }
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

        <nav class="nav">
            <a href="{{ route('student.dashboard') }}" class="{{ request()->routeIs('student.dashboard') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5v-6H9v6H4a1 1 0 01-1-1v-9.5z"/></svg>
                Dashboard
            </a>
            <a href="{{ route('student.registrations.create') }}" class="{{ request()->routeIs('student.registrations.create') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                Register Event
            </a>
            <a href="{{ route('student.registrations.index') }}" class="{{ request()->routeIs('student.registrations.index', 'student.registrations.edit') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M9 6h11M9 12h11M9 18h11M4 6h.01M4 12h.01M4 18h.01"/></svg>
                My Registrations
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

        @yield('content')
    </main>
</div>
</body>
</html>

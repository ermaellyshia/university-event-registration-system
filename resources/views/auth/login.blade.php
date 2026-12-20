<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Log in · UniEvent</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0; min-height: 100vh; font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            color: #1f2933; background: #eef3fb;
            background-image: radial-gradient(circle at 85% 0%, #dbe6fb 0 220px, transparent 221px),
                              radial-gradient(circle at 100% 85%, #dbe6fb 0 90px, transparent 91px);
            display: flex; flex-direction: column;
        }
        .topbar { display: flex; justify-content: space-between; align-items: center; padding: 22px 48px; }
        .brand { display: flex; align-items: center; gap: 10px; font-size: 1.35rem; font-weight: 600; color: #1d3a8a; }
        .tagline { font-size: .8rem; font-weight: 600; color: #2557d6; }
        main { flex: 1; display: flex; align-items: center; justify-content: center; padding: 10px 24px 30px; }

        .card { display: flex; width: 100%; max-width: 900px; min-height: 480px; background: #fff;
                border-radius: 18px; overflow: hidden; box-shadow: 0 20px 50px #1d3a8a1f; }

        /* Left panel */
        .hero { flex: 1; position: relative; color: #fff; display: flex; flex-direction: column;
                align-items: center; justify-content: center; text-align: center; padding: 40px 30px;
                background: linear-gradient(180deg, #1e3a8acc 0%, #1d4ed8b3 55%, #0f1d4acc 100%),
                            url('{{ asset('images/campus.jpg') }}') center / cover, #1e3a8a; }
        .hero h2 { margin: 14px 0 4px; font-size: 2rem; font-weight: 600; }
        .hero .sub { font-size: .95rem; opacity: .95; line-height: 1.4; }
        .hero .motto { margin-top: 26px; font-size: .85rem; font-weight: 600; }

        /* Right panel */
        .form-side { flex: 1; padding: 50px 48px 30px; display: flex; flex-direction: column; justify-content: center; }
        .form-side h1 { margin: 0; text-align: center; font-size: 1.9rem; font-weight: 500; }
        .form-side .hint { text-align: center; color: #7b8794; font-size: .8rem; margin: 4px 0 22px; }

        .tabs { display: flex; border-bottom: 1px solid #e4e7eb; margin-bottom: 22px; }
        .tabs button { flex: 1; background: none; border: 0; padding: 10px; font-size: .85rem; color: #616e7c;
                       cursor: pointer; border-bottom: 2px solid transparent; margin-bottom: -1px; }
        .tabs button.active { color: #2557d6; border-bottom-color: #2557d6; font-weight: 600; }

        .field { position: relative; margin-bottom: 14px; }
        .field svg.icon { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #9aa5b1; }
        .field input { width: 100%; padding: 12px 40px 12px 38px; border: 1px solid #d9dee5; border-radius: 8px;
                       font-size: .9rem; outline: none; }
        .field input:focus { border-color: #2557d6; box-shadow: 0 0 0 3px #2557d61f; }
        .toggle { position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: none;
                  border: 0; cursor: pointer; color: #2557d6; padding: 4px; }

        .row { display: flex; justify-content: space-between; align-items: center; font-size: .8rem; margin: 4px 0 18px; }
        .row label { display: flex; align-items: center; gap: 6px; color: #3e4c59; }

        .btn { width: 100%; display: flex; align-items: center; justify-content: center; gap: 8px; background: #2557d6;
               color: #fff; border: 0; border-radius: 8px; padding: 12px; font-size: .9rem; font-weight: 600; cursor: pointer; }
        .btn:hover { background: #1d47b8; }

        .divider { display: flex; align-items: center; gap: 10px; margin-top: 22px; font-size: .78rem; color: #9aa5b1; }
        .divider::before, .divider::after { content: ""; flex: 1; height: 1px; background: #e4e7eb; }
        .divider strong { color: #2557d6; }

        .alert { padding: 10px 12px; border-radius: 8px; font-size: .85rem; margin-bottom: 14px; }
        .alert.error { background: #fde8e8; color: #9b1c1c; }
        .alert.ok { background: #e6f4ea; color: #1e6b35; }

        footer { text-align: center; font-size: .72rem; color: #9aa5b1; padding: 0 0 18px; }

        @media (max-width: 760px) { .hero { display: none; } .form-side { padding: 36px 26px; } .topbar { padding: 18px 22px; } }
    </style>
</head>
<body>
    <div class="topbar">
        <div class="brand">
            <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round">
                <path d="M12 2 4 5v6c0 5 3.4 9.3 8 11 4.6-1.7 8-6 8-11V5l-8-3Z"/>
                <path d="m7 10 5-2.5 5 2.5-5 2.5L7 10Z"/><path d="M9 11.2v2.6c1.8 1.2 4.2 1.2 6 0v-2.6"/>
            </svg>
            UniEvent
        </div>
        <div class="tagline">Connect · Participate · Grow</div>
    </div>

    <main>
        <div class="card">
            <section class="hero">
                <svg width="74" height="74" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="1.3" stroke-linejoin="round">
                    <path d="M12 2 4 5v6c0 5 3.4 9.3 8 11 4.6-1.7 8-6 8-11V5l-8-3Z"/>
                    <path d="m7 10 5-2.5 5 2.5-5 2.5L7 10Z"/><path d="M9 11.2v2.6c1.8 1.2 4.2 1.2 6 0v-2.6"/>
                </svg>
                <h2>UniEvent</h2>
                <div class="sub">Universiti Event<br>Registration System</div>
                <div class="motto">Join. Register. Be Part of Our Events.</div>
            </section>

            <section class="form-side">
                <h1>Welcome Back!</h1>
                <p class="hint">Login to continue</p>

                @if (session('status'))
                    <div class="alert ok">{{ session('status') }}</div>
                @endif
                @if ($errors->any())
                    <div class="alert error" role="alert">{{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ url('/login') }}">
                    @csrf
                    <input type="hidden" name="login_as" id="login_as" value="{{ old('login_as', 'student') }}">

                    <div class="tabs" role="tablist">
                        <button type="button" data-role="student">Student</button>
                        <button type="button" data-role="admin">Admin</button>
                    </div>

                    <div class="field">
                        <svg class="icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg>
                        <input name="username" value="{{ old('username') }}" placeholder="Username" autocomplete="username" required autofocus>
                    </div>

                    <div class="field">
                        <svg class="icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
                        <input name="password" id="password" type="password" placeholder="Enter your password" autocomplete="current-password" required>
                        <button type="button" class="toggle" id="togglePassword" aria-label="Show password">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>

                    <div class="row">
                        <label><input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}> Remember me</label>
                    </div>

                    <button type="submit" class="btn">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><path d="m10 17 5-5-5-5"/><path d="M15 12H3"/></svg>
                        Login
                    </button>

                    <div class="divider">Don't have an account?&nbsp;<strong>Contact Admin</strong></div>
                </form>
            </section>
        </div>
    </main>

    <footer>© {{ date('Y') }} UniEvent. All rights reserved.</footer>

    <script>
        // Tab Student / Admin: tanda tab aktif dan simpan pilihan dalam medan tersembunyi
        const loginAs = document.getElementById('login_as');
        document.querySelectorAll('.tabs button').forEach(btn => {
            if (btn.dataset.role === loginAs.value) btn.classList.add('active');
            btn.addEventListener('click', () => {
                document.querySelectorAll('.tabs button').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                loginAs.value = btn.dataset.role;
            });
        });

        // Papar / sembunyi kata laluan
        document.getElementById('togglePassword').addEventListener('click', () => {
            const p = document.getElementById('password');
            p.type = p.type === 'password' ? 'text' : 'password';
        });
    </script>
</body>
</html>
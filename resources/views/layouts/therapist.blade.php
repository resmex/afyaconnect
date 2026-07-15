<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'AfyaConnect'))</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600;9..40,700&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --green: #18a258; --green-dark: #0d6b3e; --green-soft: #eafaf0; --green-border: #c6e8d5;
            --blue: #2563eb; --blue-soft: #eaf1ff;
            --amber: #d97706; --amber-soft: #fef3e0;
            --red: #ef4444; --red-soft: #fef2f2;
            --border: #e5e7eb; --bg: #f7f9f8; --text: #111827; --muted: #6b7280;
        }

        body { font-family: 'DM Sans', sans-serif; background: var(--bg); color: var(--text); }
        a { color: inherit; text-decoration: none; }

        .app-shell { display: flex; min-height: 100vh; }
        .sidebar { width: 280px; background: #fff; border-right: 1px solid var(--border); display: flex; flex-direction: column; justify-content: space-between; position: fixed; top: 0; left: 0; height: 100vh; z-index: 30; }
        .sidebar-top { padding: 24px 24px 0; }
        .sidebar-logo { display: flex; align-items: center; gap: 10px; margin-bottom: 28px; }
        .sidebar-logo .logo-icon { width: 34px; height: 34px; background: linear-gradient(155deg, #19a05a, #0d6b3e); border-radius: 9px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .sidebar-logo .logo-icon svg { width: 18px; height: 18px; color: #fff; }
        .sidebar-logo .logo-text { font-size: 16.5px; font-weight: 700; color: var(--text); }
        .sidebar-section-label { font-size: 11px; font-weight: 600; letter-spacing: 0.06em; color: #9ca3af; text-transform: uppercase; margin-bottom: 12px; }
        .nav-list { list-style: none; display: flex; flex-direction: column; gap: 3px; }
        .nav-item { display: flex; align-items: center; gap: 12px; padding: 10px 14px; border-radius: 10px; font-size: 14.5px; font-weight: 500; color: #4b5563; transition: background 0.15s, color 0.15s; }
        .nav-item svg { width: 18px; height: 18px; flex-shrink: 0; stroke: #9ca3af; transition: stroke 0.15s; }
        .nav-item:hover { background: #f3f4f6; }
        .nav-item.active { background: var(--green-soft); color: var(--green-dark); }
        .nav-item.active svg { stroke: var(--green); }
        .sidebar-bottom { border-top: 1px solid var(--border); padding: 16px 20px; display: flex; align-items: center; justify-content: space-between; }
        .user-mini { display: flex; align-items: center; gap: 10px; min-width: 0; }
        .user-avatar { width: 36px; height: 36px; border-radius: 50%; background: var(--green); color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 600; font-size: 14px; flex-shrink: 0; }
        .user-mini-text { min-width: 0; }
        .user-mini-name { font-size: 13.5px; font-weight: 600; color: var(--text); white-space: nowrap; }
        .user-mini-sub { font-size: 12px; color: var(--muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 130px; }
        .logout-btn { background: none; border: none; cursor: pointer; color: #9ca3af; padding: 6px; border-radius: 8px; display: flex; align-items: center; flex-shrink: 0; }
        .logout-btn:hover { background: #f3f4f6; color: var(--text); }
        .logout-btn svg { width: 17px; height: 17px; }

        .main-area { margin-left: 280px; flex: 1; min-width: 0; display: flex; flex-direction: column; }
        .topbar { background: #fff; border-bottom: 1px solid var(--border); padding: 16px 32px; display: flex; align-items: center; justify-content: space-between; position: sticky; top: 0; z-index: 20; }
        .topbar-right { display: flex; align-items: center; gap: 14px; margin-left: auto; }
        .lang-toggle { display: flex; gap: 4px; }
        .lang-toggle button, .lang-toggle a { padding: 5px 13px; border-radius: 8px; border: 1.5px solid transparent; font-family: inherit; font-size: 13px; font-weight: 600; cursor: pointer; text-decoration: none; display: inline-block; transition: background .15s; }
        .lang-toggle .on { background: #f0fdf4; color: #16a34a; border-color: #bbf7d0; }
        .lang-toggle .off { background: transparent; color: #9ca3af; }
        .lang-toggle .off:hover { background: #f3f4f6; color: #374151; }

        .page-content { padding: 32px; position: relative; flex: 1; }
        .page-header { margin-bottom: 24px; display: flex; align-items: flex-start; justify-content: space-between; }
        .page-header h1 { font-size: 1.85rem; font-weight: 700; letter-spacing: -0.4px; margin-bottom: 5px; }
        .page-header p { color: var(--muted); font-size: 14.5px; }

        .card { background: #fff; border: 1px solid var(--border); border-radius: 16px; padding: 22px; }
        .stat-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-bottom: 24px; }
        @media (max-width: 1100px) { .stat-grid { grid-template-columns: repeat(2, 1fr); } }
        .stat-card { background: #fff; border: 1px solid var(--border); border-radius: 16px; padding: 20px; text-align: center; }
        .stat-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px; }
        .stat-label { font-size: 11px; font-weight: 600; letter-spacing: 0.06em; color: #9ca3af; text-transform: uppercase; }
        .stat-value { font-size: 1.7rem; font-weight: 700; margin-bottom: 4px; }
        .stat-sub { font-size: 13px; color: var(--muted); }

        .split-layout { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; align-items: start; }
        .card-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 18px; }
        .card-head h3 { font-size: 1.05rem; font-weight: 700; }

        .list-row { display: flex; align-items: center; justify-content: space-between; padding: 16px 0; border-bottom: 1px solid var(--border); }
        .list-row:last-child { border-bottom: none; padding-bottom: 0; }
        .list-row-title { font-size: 14.5px; font-weight: 600; margin-bottom: 3px; }
        .list-row-sub { font-size: 13px; color: var(--muted); }

        .badge { display: inline-block; padding: 4px 11px; border-radius: 20px; font-size: 12px; font-weight: 600; }
        .badge-green { background: var(--green-soft); color: var(--green-dark); }
        .badge-blue { background: var(--blue-soft); color: var(--blue); }
        .badge-gray { background: #f3f4f6; color: #6b7280; }
        .badge-red { background: var(--red-soft); color: #b91c1c; }

        .btn-primary { background: var(--green); color: #fff; border: none; border-radius: 11px; padding: 12px 20px; font-family: inherit; font-size: 14.5px; font-weight: 600; cursor: pointer; transition: background 0.15s; display: inline-flex; align-items: center; gap: 7px; }
        .btn-primary:hover { background: var(--green-dark); }
        .btn-primary.full { width: 100%; justify-content: center; }
        .btn-primary.small { padding: 7px 14px; font-size: 12.5px; border-radius: 8px; }

        .btn-outline { background: #fff; border: 1.5px solid var(--border); color: #374151; border-radius: 10px; padding: 10px 16px; font-family: inherit; font-size: 13.5px; font-weight: 500; cursor: pointer; }
        .btn-outline:hover { border-color: #9ca3af; }
        .btn-outline.small { padding: 7px 14px; font-size: 12.5px; border-radius: 8px; }

        .info-banner { background: #f0faf5; border: 1px solid #c6e8d5; color: #166534; border-radius: 12px; padding: 14px 18px; font-size: 14px; margin-top: 20px; }

        @media (max-width: 1024px) { .split-layout { grid-template-columns: 1fr; } }
        @media (max-width: 880px) { .sidebar { display: none; } .main-area { margin-left: 0; } }

        @yield('extra-styles')
    </style>
    <link rel="stylesheet" href="{{ asset('css/afya-tables.css') }}">
</head>
<body>

<div class="app-shell">
    @include('partials.therapist-sidebar')
    <div class="main-area">
        <div class="topbar">
            <div></div>
            <div class="topbar-right">
                <div class="lang-toggle">
                    <a href="{{ route('language.switch', 'en') }}" class="{{ app()->getLocale() === 'en' ? 'on' : 'off' }}">EN</a>
                    <a href="{{ route('language.switch', 'sw') }}" class="{{ app()->getLocale() === 'sw' ? 'on' : 'off' }}">SW</a>
                </div>
            </div>
        </div>
        <div class="page-content">
            @yield('content')
        </div>
    </div>
</div>

@yield('scripts')

</body>
</html>

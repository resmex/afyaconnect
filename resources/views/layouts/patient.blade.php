<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('partials.global-preferences')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'AfyaConnect'))</title>
    <script>document.documentElement.dataset.theme=localStorage.getItem('afya-theme')||'light';</script>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600;9..40,700&display=swap" rel="stylesheet">

    <style>
        /* ============================================
           RESET & BASE
        ============================================ */
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

       :root {
    --green: #16a34a;
    --green-dark: #166534;
    --green-soft: #f0fdf4;
    --green-border: #bbf7d0;

    --blue: #2563eb;
    --blue-soft: #eff6ff;

    --amber: #d97706;
    --amber-soft: #fffbeb;

    --red: #dc2626;
    --red-soft: #fef2f2;

    --border: #e5e7eb;
    --bg: #fafafa;
    --text: #111827;
    --muted: #6b7280;
}

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
        }

        a { color: inherit; text-decoration: none; }

        /* ============================================
           APP SHELL (sidebar + main area)
        ============================================ */
        .app-shell { display: flex; min-height: 100vh; }

        /* ── Sidebar ── */
        .sidebar {
            width: 280px;
            background: #fff;
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: fixed;
            top: 0; left: 0;
            height: 100vh;
            z-index: 30;
        }

        .sidebar-top { padding: 24px 24px 0; }

        .sidebar-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 28px;
        }

        .sidebar-logo .logo-icon {
            width: 34px; height: 34px;
            background: var(--green);
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .sidebar-logo .logo-icon svg { width: 18px; height: 18px; color: #fff; }

        .sidebar-logo .logo-text {
            font-size: 16.5px;
            font-weight: 700;
            color: var(--text);
        }

        .sidebar-logo .logo-text span { color: var(--green); }

        .sidebar-section-label {
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.06em;
            color: #9ca3af;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .nav-list { list-style: none; display: flex; flex-direction: column; gap: 3px; }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 14px;
            border-radius: 10px;
            font-size: 14.5px;
            font-weight: 500;
            color: #4b5563;
            transition: background 0.15s, color 0.15s;
        }

        .nav-item svg { width: 18px; height: 18px; flex-shrink: 0; stroke: #9ca3af; transition: stroke 0.15s; }

        .nav-item:hover { background: #f3f4f6; }

        .nav-item.active {
            background: var(--green-soft);
            color: var(--green-dark);
        }

        .nav-item.active svg { stroke: var(--green); }

        /* ── Sidebar footer (user card) ── */
        .sidebar-bottom {
            border-top: 1px solid var(--border);
            padding: 16px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .user-mini { display: flex; align-items: center; gap: 10px; min-width: 0; }

        .user-avatar {
            width: 36px; height: 36px;
            border-radius: 50%;
            background: var(--green);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 14px;
            flex-shrink: 0;
        }

        .user-mini-text { min-width: 0; }
        .user-mini-name { font-size: 13.5px; font-weight: 600; color: var(--text); white-space: nowrap; }
        .user-mini-sub { font-size: 12px; color: var(--muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 130px; }

        .logout-btn {
            background: none; border: none; cursor: pointer;
            color: #9ca3af; padding: 6px; border-radius: 8px;
            display: flex; align-items: center; flex-shrink: 0;
        }
        .logout-btn:hover { background: #f3f4f6; color: var(--text); }
        .logout-btn svg { width: 17px; height: 17px; }

        /* ============================================
           MAIN AREA
        ============================================ */
        .main-area {
            margin-left: 280px;
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        /* ── Topbar ── */
        .topbar {
            background: #fff;
            border-bottom: 1px solid var(--border);
            padding: 16px 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 20px;
            position: sticky;
            top: 0;
            z-index: 20;
        }

        .topbar-search {
            flex: 1;
            max-width: 480px;
            position: relative;
        }

        .topbar-search svg {
            position: absolute;
            left: 14px; top: 50%;
            transform: translateY(-50%);
            width: 16px; height: 16px;
            stroke: #9ca3af;
        }

        .topbar-search input {
            width: 100%;
            padding: 10px 14px 10px 38px;
            border: 1.5px solid var(--border);
            border-radius: 10px;
            font-family: inherit;
            font-size: 13.5px;
            background: var(--bg);
            outline: none;
        }

        .topbar-search input:focus { border-color: var(--green); background: #fff; }

        .topbar-right { display: flex; align-items: center; gap: 14px; margin-left: auto; }

        .lang-toggle { display: flex; gap: 2px; }
        .lang-toggle button, .lang-toggle a {
            padding: 5px 12px; border-radius: 20px; border: none;
            font-family: inherit; font-size: 12.5px; font-weight: 600; cursor: pointer;
            text-decoration: none; display: inline-block;
        }
        .lang-toggle .on  { background: var(--green); color: #fff; }
        .lang-toggle .off { background: transparent; color: var(--muted); }

        .bell-btn {
            position: relative;
            background: none; border: none; cursor: pointer;
            padding: 6px; border-radius: 8px;
            display: flex; align-items: center;
        }
        .bell-btn:hover { background: #f3f4f6; }
        .bell-btn svg { width: 19px; height: 19px; stroke: #4b5563; }
        .bell-dot {
            position: absolute; top: 4px; right: 5px;
            width: 7px; height: 7px;
            background: var(--red);
            border-radius: 50%;
            border: 1.5px solid #fff;
        }

        /* ── Page content ── */
        .page-content { padding: 32px; position: relative; flex: 1; }

        .page-header {
            margin-bottom: 24px;
            display: flex;
            flex-wrap: wrap;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
        }
        /* Direct h1/p children (no button) — span full width */
        .page-header > h1 { font-size: 1.85rem; font-weight: 700; letter-spacing: -0.4px; margin-bottom: 0; flex: 1 1 100%; }
        .page-header > p  { color: var(--muted); font-size: 14.5px; flex: 1 1 100%; margin-top: 2px; }
        /* Wrapped h1+p inside a div — fills remaining space */
        .page-header > div > h1 { font-size: 1.85rem; font-weight: 700; letter-spacing: -0.4px; margin-bottom: 5px; }
        .page-header > div > p  { color: var(--muted); font-size: 14.5px; }
        .page-header > div { flex: 1 1 0; min-width: 200px; }
        /* Action button stays on the right */
        .page-header > a.btn-primary,
        .page-header > button.btn-primary { flex-shrink: 0; align-self: center; text-decoration: none; white-space: nowrap; }
        @media (max-width: 520px) {
            .page-header > a.btn-primary,
            .page-header > button.btn-primary { width: 100%; justify-content: center; }
        }

        /* ============================================
           REUSABLE COMPONENTS
        ============================================ */

        /* Hero banner (home page) */
        .hero-banner {
            background: var(--green);
            border: 1px solid var(--green);
            border-radius: 16px;
            padding: 26px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
            color: #fff;
        }
        .hero-banner .eyebrow { font-size: 11px; font-weight: 700; letter-spacing: 0.08em; color:#dcfce7; margin-bottom: 6px; }
        .hero-banner h2 { font-size: 1.9rem; font-weight: 700; margin-bottom: 6px; }
        .hero-banner p { font-size: 14.5px; color:#f0fdf4; }
        .hero-cta {
            background: var(--green);
            border: 1px solid var(--green);
            color: #fff;
            padding: 11px 20px;
            border-radius: 10px;
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
        }
        .hero-cta:hover { background: var(--green-dark); }

        /* Generic card */
        .card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 22px;
        }

        /* Quick action grid */
        .quick-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 24px;
        }
        .quick-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 20px;
            cursor: pointer;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            min-height: 120px;
            transition: border-color 0.15s, box-shadow 0.15s;
        }
        .quick-card:hover { border-color: #c8cdd4; box-shadow: 0 2px 10px rgba(0,0,0,0.04); }
        .icon-circle {
            width: 42px; height: 42px;
            border-radius: 11px;
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 14px;
        }
        .icon-circle svg { width: 20px; height: 20px; }
        .icon-circle.c-green  { background: var(--green-soft); }
        .icon-circle.c-green svg  { stroke: var(--green); }
        .icon-circle.c-blue   { background: var(--blue-soft); }
        .icon-circle.c-blue svg   { stroke: var(--blue); }
        .icon-circle.c-amber  { background: var(--amber-soft); }
        .icon-circle.c-amber svg  { stroke: var(--amber); }
        .quick-card .qc-title { font-size: 14.5px; font-weight: 600; color: var(--text); }

        /* Two column page layout (main + side) */
        .split-layout {
            display: grid;
            grid-template-columns: 1fr 360px;
            gap: 20px;
            align-items: start;
        }

        /* Card header row */
        .card-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 18px;
        }
        .card-head h3 { font-size: 1.05rem; font-weight: 700; }
        .card-head a, .card-link {
            color: var(--green);
            font-size: 13.5px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 3px;
        }

        /* Map placeholder */
        .map-box {
            position: relative;
            background: var(--green-soft);
            border-radius: 14px;
            height: 340px;
            overflow: hidden;
            margin-bottom: 14px;
        }
        .map-pin {
            position: absolute;
            width: 30px; height: 30px;
            background: var(--green);
            border-radius: 50% 50% 50% 0;
            transform: rotate(-45deg);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .map-pin svg { width: 13px; height: 13px; stroke: #fff; transform: rotate(45deg); }
        .map-tag {
            position: absolute;
            bottom: 12px; right: 12px;
            background: #fff;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 12px;
            color: var(--muted);
            box-shadow: 0 1px 4px rgba(0,0,0,0.08);
        }
        .map-caption { display: flex; align-items: center; gap: 6px; font-size: 13.5px; color: var(--muted); }
        .map-caption svg { width: 15px; height: 15px; stroke: var(--green); }

        /* List rows (appointments, transactions, timeline) */
        .list-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 0;
            border-bottom: 1px solid var(--border);
        }
        .list-row:last-child { border-bottom: none; padding-bottom: 0; }
        .list-row-title { font-size: 14.5px; font-weight: 600; margin-bottom: 3px; }
        .list-row-sub { font-size: 13px; color: var(--muted); }

        /* Badge */
        .badge {
            display: inline-block;
            padding: 4px 11px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .badge-green  { background: var(--green-soft); color: var(--green-dark); }
        .badge-blue   { background: var(--blue-soft); color: var(--blue); }
        .badge-gray   { background: #f3f4f6; color: #6b7280; }
        .badge-red    { background: var(--red-soft); color: #b91c1c; }

        /* Buttons (reused across pages) */
        .btn-primary {
            background: var(--green);
            color: #fff;
            border: none;
            border-radius: 11px;
            padding: 12px 20px;
            font-family: inherit;
            font-size: 14.5px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.15s;
        }
        .btn-primary:hover { background: var(--green-dark); }
        .btn-primary.full { width: 100%; }

        .btn-outline {
            background: #fff;
            border: 1.5px solid var(--border);
            color: #374151;
            border-radius: 10px;
            padding: 10px 16px;
            font-family: inherit;
            font-size: 13.5px;
            font-weight: 500;
            cursor: pointer;
        }
        .btn-outline:hover { border-color: #9ca3af; }

        /* Form elements (shared) */
        .form-group { margin-bottom: 16px; }
        label { display: block; font-size: 13.5px; font-weight: 500; color: #374151; margin-bottom: 6px; }

        input[type="text"], input[type="email"], input[type="tel"],
        input[type="password"], input[type="date"], input[type="number"],
        select, textarea {
            width: 100%;
            padding: 11px 14px;
            border: 1.5px solid var(--border);
            border-radius: 10px;
            font-family: inherit;
            font-size: 14px;
            color: var(--text);
            background: var(--bg);
            outline: none;
            transition: border-color 0.15s, box-shadow 0.15s, background 0.15s;
        }
        input:focus, select:focus, textarea:focus {
            border-color: var(--green);
            background: #fff;
            box-shadow: 0 0 0 3px rgba(24,162,88,0.1);
        }
        textarea { resize: vertical; min-height: 90px; }

        .error-msg { color: #dc2626; font-size: 12px; margin-top: 4px; }
        input.is-invalid, select.is-invalid, textarea.is-invalid { border-color: #f87171; }

        /* ============================================
           RESPONSIVE
        ============================================ */
        @media (max-width: 1024px) {
            .split-layout { grid-template-columns: 1fr; }
            .quick-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 600px) {
            .quick-grid { grid-template-columns: 1fr; }
        }

        @media (max-width: 880px) {
            .sidebar { display: none; }
            .main-area { margin-left: 0; }
        }

        html[data-theme="dark"] {
            --bg:#0f172a; --text:#f8fafc; --muted:#94a3b8; --border:#334155;
            --green-soft:#143322; --green-border:#28643d; --blue-soft:#172554; --amber-soft:#422006;
        }
        html[data-theme="dark"] body,
        html[data-theme="dark"] .main-area { background:#0f172a; color:var(--text); }
        html[data-theme="dark"] .sidebar,
        html[data-theme="dark"] .topbar,
        html[data-theme="dark"] .card,
        html[data-theme="dark"] .quick-card,
        html[data-theme="dark"] .hero-banner,
        html[data-theme="dark"] #notification-panel { background:#111827!important; border-color:var(--border)!important; }
        html[data-theme="dark"] .hero-banner { background:#257a5a!important; border-color:#257a5a!important; }
        html[data-theme="dark"] input,
        html[data-theme="dark"] select,
        html[data-theme="dark"] textarea { background:#0f172a!important; color:#f8fafc!important; border-color:#475569!important; }
        html[data-theme="dark"] .list-row,
        html[data-theme="dark"] .nav-item:hover { border-color:#334155; background:#172033; }
        html[data-theme="dark"] .list-row-title,
        html[data-theme="dark"] .card-head h3 { color:#f8fafc; }

    </style>
    @yield('extra-styles')
    <link rel="stylesheet" href="{{ asset('css/afya-tables.css') }}">
</head>
<body>

<div class="app-shell">

    @include('partials.patient-sidebar')

    <div class="main-area">

        @include('partials.patient-topbar')

        <div class="page-content">
            @yield('content')
        </div>

    </div>

</div>

@include('partials.sidebar-toggle')
@yield('scripts')

</body>
</html>

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('partials.global-preferences')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'AfyaConnect Admin')</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600;9..40,700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
        :root {
            --green:#16a34a; --green-dark:#166534; --green-soft:#f0fdf4;
            --border:#e5e7eb; --bg:#f9fafb; --text:#111827; --muted:#6b7280;
            --red:#dc2626; --red-soft:#fef2f2;
            --blue:#2563eb; --blue-soft:#eff6ff;
        }
        body { font-family:'DM Sans',sans-serif; background:var(--bg); color:var(--text); }
        a { color:inherit; text-decoration:none; }
        .app-shell { display:flex; min-height:100vh; }
        .sidebar { width:260px; background:#111827; color:#d1d5db; display:flex; flex-direction:column; justify-content:space-between; position:fixed; top:0; left:0; height:100vh; z-index:30; }
        .sidebar-top { padding:24px 20px 0; }
        .sidebar-logo { display:flex; align-items:center; gap:10px; margin-bottom:28px; color:#fff; font-size:16px; font-weight:700; }
        .sidebar-logo .logo-icon { width:32px; height:32px; background:var(--green); border-radius:8px; display:flex; align-items:center; justify-content:center; }
        .nav-list { list-style:none; display:flex; flex-direction:column; gap:2px; }
        .nav-item { display:flex; align-items:center; gap:12px; padding:10px 12px; border-radius:8px; font-size:14px; font-weight:500; color:#9ca3af; transition:background 0.15s,color 0.15s; }
        .nav-item svg { width:17px; height:17px; flex-shrink:0; }
        .nav-item:hover { background:#1f2937; color:#fff; }
        .nav-item.active { background:#1f2937; color:#fff; }
        .main-area { margin-left:260px; flex:1; min-width:0; }
        .topbar { background:#fff; border-bottom:1px solid var(--border); padding:14px 28px; display:flex; align-items:center; justify-content:space-between; position:sticky; top:0; z-index:20; }
        .topbar h2 { font-size:16px; font-weight:600; }
        .page-content { padding:28px; }
        .page-header { margin-bottom:22px; }
        .page-header h1 { font-size:1.7rem; font-weight:700; margin-bottom:4px; }
        .page-header p { color:var(--muted); font-size:14px; }
        .card { background:#fff; border:1px solid var(--border); border-radius:14px; padding:20px; }
        .stats-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:14px; margin-bottom:22px; }
        .stat-card { background:#fff; border:1px solid var(--border); border-radius:12px; padding:18px; }
        .stat-card .stat-val { font-size:26px; font-weight:700; }
        .stat-card .stat-label { font-size:12.5px; color:var(--muted); margin-top:2px; }
        .badge { display:inline-block; padding:3px 10px; border-radius:20px; font-size:12px; font-weight:600; }
        .badge-green { background:var(--green-soft); color:var(--green-dark); }
        .badge-gray { background:#f3f4f6; color:#6b7280; }
        .badge-blue { background:var(--blue-soft); color:var(--blue); }
        .badge-red { background:var(--red-soft); color:#b91c1c; }
        .btn-primary { background:var(--green); color:#fff; border:none; border-radius:9px; padding:10px 18px; font-family:inherit; font-size:14px; font-weight:600; cursor:pointer; }
        table { width:100%; border-collapse:collapse; }
        th, td { padding:10px 14px; text-align:left; border-bottom:1px solid var(--border); font-size:13.5px; }
        th { font-weight:600; color:var(--muted); font-size:12px; text-transform:uppercase; letter-spacing:0.04em; }
        .sidebar-bottom { border-top:1px solid #374151; padding:14px 20px; display:flex; align-items:center; justify-content:space-between; }
        .user-mini { display:flex; align-items:center; gap:10px; }
        .user-avatar { width:32px; height:32px; border-radius:50%; background:var(--green); color:#fff; display:flex; align-items:center; justify-content:center; font-weight:600; font-size:13px; flex-shrink:0; }
        .user-mini-name { font-size:13px; font-weight:600; color:#fff; }
        .user-mini-sub { font-size:11.5px; color:#6b7280; }
        .logout-btn { background:none; border:none; cursor:pointer; color:#6b7280; padding:6px; border-radius:6px; }
        .logout-btn:hover { color:#fff; }
        .logout-btn svg { width:16px; height:16px; }
        @media (max-width:880px) { .sidebar { display:none; } .main-area { margin-left:0; } }
        @yield('extra-styles')
    </style>
    <link rel="stylesheet" href="{{ asset('css/afya-tables.css') }}">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <div class="sidebar-top">
            <a href="{{ route('admin.dashboard') }}" class="sidebar-logo">
                <span class="logo-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:16px;height:16px;">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    </svg>
                </span>
                AfyaConnect Admin
            </a>
            <ul class="nav-list">
                <li><a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/></svg>
                    Dashboard
                </a></li>
                <li><a href="{{ route('admin.users') }}" class="nav-item {{ request()->routeIs('admin.users') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    Users
                </a></li>
                <li><a href="{{ route('profile.edit') }}" class="nav-item {{ request()->routeIs('profile.edit') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    Profile
                </a></li>
            </ul>
        </div>
        <div class="sidebar-bottom">
            <div class="user-mini">
                @if (auth()->user()->profile_photo)
                    <img src="{{ Storage::url('profile-photos/'.auth()->user()->profile_photo) }}"
                         alt="" class="user-avatar" style="object-fit:cover;">
                @else
                    <div class="user-avatar">{{ strtoupper(substr(auth()->user()->first_name ?? 'A', 0, 1)) }}</div>
                @endif
                <div>
                    <div class="user-mini-name">{{ auth()->user()->first_name ?? 'Admin' }}</div>
                    <div class="user-mini-sub">System Admin</div>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-btn">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                </button>
            </form>
        </div>
    </aside>

    <div class="main-area">
        <div class="topbar">
            <h2>@yield('title', 'Admin Dashboard')</h2>
            <span style="font-size:13px; color:var(--muted);">AfyaConnect System Admin</span>
        </div>
        <div class="page-content">
            @yield('content')
        </div>
    </div>
</div>
@include('partials.sidebar-toggle')
@yield('scripts')
</body>
</html>

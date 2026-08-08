<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('partials.global-preferences')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'AfyaConnect') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600;9..40,700&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after {
            margin: 0; padding: 0;
            box-sizing: border-box;
        }

        :root {
            --green:       #18a258;
            --green-dark:  #0d6b3e;
            --border:      #e5e7eb;
            --bg:          #f9fafb;
            --text:        #111827;
            --muted:       #6b7280;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            min-height: 100vh;
            display: flex;
            background: #fff;
        }

        /* ───────────────────────────────────────
           LEFT GREEN PANEL
        ─────────────────────────────────────── */
        .left-panel {
            position: fixed;
            top: 0; left: 0;
            width: 50%;
            height: 100vh;
            background: linear-gradient(
                155deg,
                #19a05a 0%,
                #0d6b3e 38%,
                #0b6060 68%,
                #0a4a6e 100%
            );
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 36px 48px;
            overflow: hidden;
        }

        /* Subtle radial glow */
        .left-panel::before {
            content: '';
            position: absolute;
            width: 600px; height: 600px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255,255,255,0.04) 0%, transparent 70%);
            top: -150px; left: -100px;
            pointer-events: none;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 9px;
            color: #fff;
            font-size: 16.5px;
            font-weight: 600;
            letter-spacing: -0.2px;
            position: relative;
            z-index: 1;
            text-decoration: none;
        }

        .logo svg {
            width: 20px; height: 20px;
            flex-shrink: 0;
        }

        .left-body {
            position: relative;
            z-index: 1;
        }

        .left-body h1 {
            font-size: 2.1rem;
            font-weight: 700;
            color: #fff;
            line-height: 1.22;
            letter-spacing: -0.5px;
            margin-bottom: 12px;
        }

        .left-body p {
            color: rgba(255,255,255,0.72);
            font-size: 14.5px;
            line-height: 1.65;
            margin-bottom: 32px;
            max-width: 340px;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 12px;
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 11px;
            padding: 12px 16px;
            color: rgba(255,255,255,0.9);
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 9px;
        }

        .feature-item svg {
            width: 16px; height: 16px;
            flex-shrink: 0;
        }

        .left-footer {
            color: rgba(255,255,255,0.32);
            font-size: 12px;
            position: relative;
            z-index: 1;
        }

        /* ───────────────────────────────────────
           RIGHT WHITE PANEL
        ─────────────────────────────────────── */
        .right-panel {
            margin-left: 50%;
            width: 50%;
            min-height: 100vh;
            background: #fff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 48px 72px;
            overflow-y: auto;
        }

        /* ───────────────────────────────────────
           LANGUAGE SWITCHER
        ─────────────────────────────────────── */
        .lang-switch {
            position: fixed;
            top: 20px; right: 22px;
            display: flex;
            gap: 2px;
            z-index: 50;
            padding: 3px;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 999px;
            box-shadow: 0 1px 3px rgba(15,23,42,.08);
        }

        .lang-switch button, .lang-switch a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 35px;
            padding: 5px 9px;
            border-radius: 999px;
            border: none;
            font-family: inherit;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.15s;
        }

        .lang-switch .lang-active { background: var(--green); color: #fff; }
        .lang-switch .lang-off    { background: transparent; color: var(--muted); }

        /* ───────────────────────────────────────
           SHARED FORM STYLES
        ─────────────────────────────────────── */
        h2 {
            font-size: 1.7rem;
            font-weight: 700;
            color: var(--text);
            letter-spacing: -0.4px;
            margin-bottom: 5px;
        }

        .subtitle {
            color: var(--muted);
            font-size: 14px;
            margin-bottom: 26px;
        }

        .form-group {
            margin-bottom: 17px;
        }

        label {
            display: block;
            font-size: 13.5px;
            font-weight: 500;
            color: #374151;
            margin-bottom: 6px;
        }

        input[type="text"],
        input[type="email"],
        input[type="tel"],
        input[type="password"] {
            width: 100%;
            padding: 11.5px 14px;
            border: 1.5px solid var(--border);
            border-radius: 10px;
            font-family: inherit;
            font-size: 14px;
            color: var(--text);
            background: var(--bg);
            outline: none;
            transition: border-color 0.15s, box-shadow 0.15s, background 0.15s;
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="tel"]:focus,
        input[type="password"]:focus {
            border-color: var(--green);
            background: #fff;
            box-shadow: 0 0 0 3px rgba(24,162,88,0.1);
        }

        input.is-invalid {
            border-color: #f87171;
        }

        input.is-invalid:focus {
            box-shadow: 0 0 0 3px rgba(239,68,68,0.1);
        }

        .error-msg {
            color: #dc2626;
            font-size: 12px;
            margin-top: 4px;
        }

        .btn-primary {
            width: 100%;
            padding: 13px;
            background: var(--green);
            color: #fff;
            border: none;
            border-radius: 11px;
            font-family: inherit;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            letter-spacing: 0.1px;
            transition: background 0.15s;
            margin-top: 6px;
        }

        .btn-primary:hover { background: var(--green-dark); }
        .btn-primary:active { transform: scale(0.99); }

        .bottom-link {
            text-align: center;
            margin-top: 22px;
            font-size: 14px;
            color: var(--muted);
        }

        .bottom-link a {
            color: var(--green);
            font-weight: 600;
            text-decoration: none;
        }

        .bottom-link a:hover { text-decoration: underline; }

        /* ───────────────────────────────────────
           RESPONSIVE
        ─────────────────────────────────────── */
        @media (max-width: 780px) {
            .left-panel { display: none; }
            .right-panel { width: 100%; margin-left: 0; padding: 32px 22px; }
        }
    </style>
</head>
<body>

    {{-- ── Left green panel ── --}}
    <aside class="left-panel">
        <a href="/" class="logo">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
            </svg>
            AfyaConnect
        </a>

        <div class="left-body">
            <h1>Care that knows you, wherever you go.</h1>
            <p>From Dar to Arusha, AfyaConnect links patients with doctors, nurses, pharmacies and labs in one place.</p>

            <div class="feature-item">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                </svg>
                Verified providers only
            </div>

            <div class="feature-item">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="12" y1="8" x2="12" y2="12"/>
                    <line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
                Emergency SOS in one tap
            </div>

            <div class="feature-item">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                    <circle cx="12" cy="10" r="3"/>
                </svg>
                Live home-nurse tracking
            </div>
        </div>

        <div class="left-footer">© 2026 AfyaConnect</div>
    </aside>

    {{-- ── Language switcher ── --}}
    <div class="lang-switch">
        <a href="{{ route('language.switch', 'en') }}" class="{{ app()->getLocale() === 'en' ? 'lang-active' : 'lang-off' }}">EN</a>
        <a href="{{ route('language.switch', 'sw') }}" class="{{ app()->getLocale() === 'sw' ? 'lang-active' : 'lang-off' }}">SW</a>
    </div>

    {{-- ── Right panel ── --}}
    <main class="right-panel">
        @yield('content')
    </main>

</body>
</html>

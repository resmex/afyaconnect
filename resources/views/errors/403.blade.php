<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Access Denied — AfyaConnect</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600;9..40,700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'DM Sans', sans-serif;
            background: #f9fafb;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 24px;
        }
        .box {
            background: #fff;
            border-radius: 16px;
            padding: 48px 40px;
            max-width: 440px;
            width: 100%;
            text-align: center;
            box-shadow: 0 1px 4px rgba(0,0,0,.07);
            border: 1px solid #e5e7eb;
        }
        .code {
            font-size: 64px;
            font-weight: 700;
            color: #e5e7eb;
            line-height: 1;
            margin-bottom: 12px;
        }
        h1 {
            font-size: 22px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 10px;
        }
        p {
            font-size: 14px;
            color: #6b7280;
            line-height: 1.6;
            margin-bottom: 28px;
        }
        .btn-row {
            display: flex;
            gap: 10px;
            justify-content: center;
            flex-wrap: wrap;
        }
        .btn-primary {
            display: inline-block;
            background: #16a34a;
            color: #fff;
            padding: 11px 22px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            font-family: inherit;
        }
        .btn-primary:hover { background: #15803d; }
        .btn-outline {
            display: inline-block;
            background: #fff;
            color: #374151;
            padding: 11px 22px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            border: 1.5px solid #e5e7eb;
            cursor: pointer;
            font-family: inherit;
        }
        .btn-outline:hover { border-color: #9ca3af; }
    </style>
</head>
<body>
    @php
        $user = auth()->user();
        $dashboardRoute = match($user?->role) {
            'patient'        => 'patient.dashboard',
            'doctor'         => 'doctor.dashboard',
            'nurse'          => 'nurse.dashboard',
            'therapist'      => 'therapist.dashboard',
            'hospital_admin' => 'hospital.dashboard',
            'lab_admin'      => 'lab.dashboard',
            'pharmacy_admin' => 'pharmacy.dashboard',
            'system_admin'   => 'admin.dashboard',
            default          => null,
        };
    @endphp

    <div class="box">
        <div class="code">403</div>
        <h1>Access Denied</h1>
        <p>You do not have permission to view this page.<br>
           If you think this is a mistake, please contact your administrator.</p>

        <div class="btn-row">
            @if ($dashboardRoute)
                <a href="{{ route($dashboardRoute) }}" class="btn-primary">Go to My Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="btn-primary">Log in</a>
            @endif

            @if (auth()->check())
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-outline">Logout</button>
                </form>
            @endif
        </div>
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>500 — Server Error · AfyaConnect</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; background: #f9fafb; display: flex; align-items: center; justify-content: center; min-height: 100vh; padding: 24px; }
        .box { background: #fff; border-radius: 16px; padding: 48px 40px; max-width: 440px; width: 100%; text-align: center; box-shadow: 0 1px 3px rgba(0,0,0,.08); }
        .icon { font-size: 52px; margin-bottom: 16px; }
        h1 { font-size: 28px; font-weight: 700; color: #111827; margin-bottom: 10px; }
        p { font-size: 15px; color: #6b7280; line-height: 1.6; margin-bottom: 28px; }
        a { display: inline-block; background: #16a34a; color: #fff; padding: 11px 24px; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: 600; }
        a:hover { background: #15803d; }
    </style>
</head>
<body>
    <div class="box">
        <div class="icon">⚠️</div>
        <h1>Something Went Wrong</h1>
        <p>We're having trouble processing your request. Our team has been notified. Please try again in a moment.</p>
        <a href="{{ url('/') }}">Go Home</a>
    </div>
</body>
</html>

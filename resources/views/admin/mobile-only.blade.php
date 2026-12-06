<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Use Mobile App</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Arial, sans-serif; }
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            padding: 20px;
        }
        .notice-card {
            background: #ffffff;
            max-width: 480px;
            width: 100%;
            border-radius: 16px;
            padding: 40px 32px;
            text-align: center;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.35);
        }
        .icon {
            width: 72px;
            height: 72px;
            background: #eff6ff;
            color: #2563eb;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 34px;
            margin-bottom: 18px;
        }
        h1 { font-size: 22px; color: #0f172a; margin-bottom: 12px; }
        p { font-size: 15px; color: #475569; line-height: 1.7; margin-bottom: 24px; }
        .badge {
            display: inline-block;
            background: #fef3c7;
            color: #92400e;
            padding: 6px 14px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 18px;
        }
        .btn {
            display: inline-block;
            padding: 12px 26px;
            border-radius: 10px;
            background: #2563eb;
            color: #fff;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }
        .btn:hover { background: #1d4ed8; }
    </style>
</head>
<body>
    <div class="notice-card">
        <div class="icon">📱</div>
        <div class="badge">Dashboard is for Library Owners Only</div>
        <h1>Welcome, {{ $userName ?? 'User' }}!</h1>
        <p>
            This account is registered as a standard customer.<br>
            Please use the <strong>Library Mobile App</strong> to browse books, search, manage favorites, and place borrow orders.
        </p>
        <a href="{{ route('admin.login') }}" class="btn">Back to Login</a>
    </div>
</body>
</html>

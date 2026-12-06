<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Library Dashboard')</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Arial, sans-serif; }
        body {
            background: #f1f5f9;
            color: #0f172a;
            display: flex;
            min-height: 100vh;
        }
        .sidebar {
            width: 270px;
            background: #0f172a;
            color: #e2e8f0;
            display: flex;
            flex-direction: column;
            padding: 24px 16px;
            flex-shrink: 0;
        }
        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 18px;
            font-weight: 700;
            color: #ffffff;
            padding: 0 10px 20px;
            border-bottom: 1px solid #1e293b;
            margin-bottom: 18px;
        }
        .nav-section-title {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
            padding: 12px 12px 6px;
            font-weight: 700;
        }
        .nav-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 11px 12px;
            border-radius: 10px;
            color: #cbd5e1;
            text-decoration: none;
            font-size: 14px;
            margin-bottom: 4px;
            transition: background 0.15s, color 0.15s;
        }
        .nav-link:hover { background: #1e293b; color: #ffffff; }
        .nav-link.active { background: #2563eb; color: #ffffff; font-weight: 600; }
        .nav-label { display: flex; align-items: center; gap: 10px; }
        .pill {
            font-size: 11px;
            padding: 2px 8px;
            border-radius: 999px;
            background: #1e293b;
            color: #94a3b8;
        }
        .pill-warn { background: #f59e0b; color: #0f172a; font-weight: 700; }
        .sidebar-footer {
            margin-top: auto;
            padding-top: 16px;
            border-top: 1px solid #1e293b;
        }
        .logout-btn {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #334155;
            background: transparent;
            color: #fca5a5;
            border-radius: 10px;
            cursor: pointer;
            font-size: 14px;
            text-align: center;
        }
        .logout-btn:hover { background: #7f1d1d; color: #fff; border-color: #7f1d1d; }
        .main {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }
        .topbar {
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 16px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .topbar h2 { font-size: 19px; color: #0f172a; }
        .admin-badge {
            display: flex;
            align-items: center;
            gap: 8px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 6px 14px;
            border-radius: 999px;
            font-size: 13px;
            color: #334155;
        }
        .content { padding: 28px; }
    </style>
    @stack('styles')
</head>
<body>
    <aside class="sidebar">
        <div class="sidebar-brand">
            <span>📚</span>
            <span>Library Admin</span>
        </div>

        <div class="nav-section-title">Library &amp; Books</div>
        <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <span class="nav-label">📖 Available Books</span>
        </a>
        <a href="#add-book" class="nav-link" title="Add a new book to inventory">
            <span class="nav-label">➕ Add New Book</span>
            <span class="pill">Soon</span>
        </a>
        <a href="#search-books" class="nav-link" title="Search books by title or category">
            <span class="nav-label">🔍 Search Books / Categories</span>
            <span class="pill">Soon</span>
        </a>
        <a href="#categories" class="nav-link" title="Manage book categories">
            <span class="nav-label">🏷️ Categories</span>
            <span class="pill">Soon</span>
        </a>

        <div class="nav-section-title">Orders &amp; Finance</div>
        <a href="#orders" class="nav-link" title="View orders, update borrowing status &amp; payment status">
            <span class="nav-label">📦 Borrow Orders</span>
            @if(($pendingOrdersCount ?? 0) > 0)
                <span class="pill pill-warn">{{ $pendingOrdersCount }}</span>
            @else
                <span class="pill">Soon</span>
            @endif
        </a>
        <a href="#payments" class="nav-link" title="Track user wallets &amp; payment statuses">
            <span class="nav-label">💳 Payments &amp; Wallets</span>
            <span class="pill">Soon</span>
        </a>

        <div class="nav-section-title">Extra Features</div>
        <a href="#notifications" class="nav-link" title="New borrow requests &amp; return reminders">
            <span class="nav-label">🔔 Notifications</span>
            <span class="pill">Soon</span>
        </a>
        <a href="#reports" class="nav-link" title="Borrowed books &amp; orders reports by date range">
            <span class="nav-label">📊 Reports</span>
            <span class="pill">Soon</span>
        </a>
        <a href="#language" class="nav-link" title="Switch language English / Arabic (LTR / RTL)">
            <span class="nav-label">🌐 Language (EN / AR)</span>
            <span class="pill">LTR</span>
        </a>

        <div class="sidebar-footer">
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="logout-btn">Sign Out</button>
            </form>
        </div>
    </aside>

    <div class="main">
        <header class="topbar">
            <h2>@yield('page-title', 'Dashboard')</h2>
            <div class="admin-badge">
                <span>👤</span>
                <span>{{ auth()->user()->name ?? 'Admin' }}</span>
            </div>
        </header>

        <main class="content">
            @yield('content')
        </main>
    </div>
</body>
</html>

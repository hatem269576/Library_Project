<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payments &amp; Wallets - Library Dashboard</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif; }
        body { background-color: #f3f6fa; color: #1e293b; display: flex; min-height: 100vh; }

        .sidebar {
            width: 245px;
            background-color: #0f172a;
            color: #cbd5e1;
            display: flex;
            flex-direction: column;
            padding: 20px 14px;
            flex-shrink: 0;
        }
        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 6px 10px 24px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            margin-bottom: 20px;
            color: #ffffff;
            font-size: 18px;
            font-weight: 700;
        }
        .sidebar-section-title {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.06em;
            color: #64748b;
            padding: 12px 10px 8px;
            text-transform: uppercase;
        }
        .nav-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 12px;
            border-radius: 8px;
            color: #cbd5e1;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 4px;
            transition: background-color 0.15s ease, color 0.15s ease;
        }
        .nav-item:hover { background-color: rgba(255, 255, 255, 0.06); color: #ffffff; }
        .nav-item.active { background-color: #2563eb; color: #ffffff; font-weight: 600; }
        .nav-left { display: flex; align-items: center; gap: 10px; }
        .badge-soon {
            font-size: 11px;
            padding: 2px 8px;
            border-radius: 999px;
            background-color: rgba(148, 163, 184, 0.18);
            color: #94a3b8;
        }

        .main-wrapper { flex: 1; display: flex; flex-direction: column; min-width: 0; }
        .page-header {
            background-color: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 18px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .header-title { font-size: 20px; font-weight: 700; color: #0f172a; }
        .user-pill {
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

        .content { padding: 24px 28px; }
        .alert-success {
            background-color: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 14px;
            margin-bottom: 18px;
        }
        .alert-error {
            background-color: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 14px;
            margin-bottom: 18px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
            margin-bottom: 22px;
        }
        .stat-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 18px 20px;
        }
        .stat-label { font-size: 13px; color: #64748b; margin-bottom: 6px; }
        .stat-value { font-size: 26px; font-weight: 700; color: #0f172a; }

        .table-card {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
            overflow: hidden;
        }
        .table-card-header {
            padding: 18px 22px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 16px;
            font-weight: 700;
            color: #0f172a;
        }
        .table-responsive { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        thead th {
            padding: 14px 18px;
            font-size: 13px;
            font-weight: 600;
            color: #64748b;
            border-bottom: 1px solid #e2e8f0;
            white-space: nowrap;
        }
        tbody td {
            padding: 14px 18px;
            font-size: 14px;
            color: #334155;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }
        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover { background-color: #f8fafc; }

        .method-badge {
            display: inline-block;
            background-color: #eff6ff;
            color: #1d4ed8;
            font-size: 12px;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 999px;
            text-transform: uppercase;
        }
        .balance-badge {
            display: inline-block;
            background-color: #dcfce7;
            color: #15803d;
            font-size: 13px;
            font-weight: 700;
            padding: 4px 12px;
            border-radius: 999px;
        }
        .deposit-form {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .deposit-input {
            width: 120px;
            padding: 8px 10px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 13px;
            background: #f8fafc;
        }
        .deposit-input:focus {
            outline: none;
            background: #ffffff;
            border-color: #2563eb;
        }
        .deposit-btn {
            background: #2563eb;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            padding: 8px 14px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }
        .deposit-btn:hover { background: #1d4ed8; }
        .empty-state { text-align: center; padding: 36px 20px; color: #64748b; font-size: 14px; }

        @media (max-width: 768px) {
            body { flex-direction: column; }
            .sidebar { width: 100%; }
        }
    </style>
</head>
<body>
    <aside class="sidebar">
        <div class="sidebar-brand">
            <span>📚</span>
            <span>Library Admin</span>
        </div>

        <div class="sidebar-section-title">Library &amp; Books</div>
        <a href="{{ route('admin.dashboard') }}" class="nav-item">
            <span class="nav-left"><span>📖</span><span>Available Books</span></span>
        </a>
        <a href="{{ route('admin.books.create') }}" class="nav-item">
            <span class="nav-left"><span>➕</span><span>Add New Book</span></span>
        </a>

        <div class="sidebar-section-title">Orders &amp; Finance</div>
        <a href="#" class="nav-item">
            <span class="nav-left"><span>📦</span><span>Borrow Orders</span></span>
            <span class="badge-soon">Soon</span>
        </a>
        <a href="{{ route('admin.wallets') }}" class="nav-item active">
            <span class="nav-left"><span>💳</span><span>Payments &amp; Wallets</span></span>
        </a>

        <div class="sidebar-section-title">Extra Features</div>
        <a href="#" class="nav-item">
            <span class="nav-left"><span>🔔</span><span>Notifications</span></span>
            <span class="badge-soon">Soon</span>
        </a>
        <a href="{{ route('admin.reports') }}" class="nav-item">
            <span class="nav-left"><span>📊</span><span>Reports</span></span>
        </a>
        <a href="#" class="nav-item">
            <span class="nav-left"><span>🌐</span><span>Language (EN / AR)</span></span>
            <span class="badge-soon">LTR</span>
        </a>
    </aside>

    <div class="main-wrapper">
        <header class="page-header">
            <h1 class="header-title">Payments &amp; User Wallets</h1>
            <div class="user-pill">
                <span>👤</span>
                <span>{{ auth()->user()->name ?? 'admin' }}</span>
            </div>
        </header>

        <main class="content">
            @if (session('success'))
                <div class="alert-success">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert-error">{{ $errors->first() }}</div>
            @endif

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-label">Total Customers</div>
                    <div class="stat-value">{{ $totalUsers }}</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Total Balances</div>
                    <div class="stat-value">${{ number_format($totalBalance, 2) }}</div>
                </div>
            </div>

            <div class="table-card">
                <div class="table-card-header">User Wallets ({{ $users->count() }})</div>

                @if ($users->isEmpty())
                    <div class="empty-state">No customers registered yet.</div>
                @else
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>User Name</th>
                                    <th>Phone</th>
                                    <th>Location</th>
                                    <th>Pay Method</th>
                                    <th>Balance</th>
                                    <th>Deposit Money</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($users as $user)
                                    <tr>
                                        <td>{{ $user->id }}</td>
                                        <td><strong>{{ $user->name }}</strong></td>
                                        <td>{{ $user->phone }}</td>
                                        <td>{{ $user->location }}</td>
                                        <td>
                                            <span class="method-badge">
                                                {{ $user->wallet?->pay_method ?? 'cash' }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="balance-badge">
                                                ${{ number_format((float) ($user->wallet?->balance ?? 0), 2) }}
                                            </span>
                                        </td>
                                        <td>
                                            <form class="deposit-form" method="POST" action="{{ route('admin.wallets.deposit', $user->id) }}">
                                                @csrf
                                                <input
                                                    type="number"
                                                    name="amount"
                                                    class="deposit-input"
                                                    step="0.01"
                                                    min="1"
                                                    placeholder="Amount"
                                                    required
                                                >
                                                <button type="submit" class="deposit-btn">Deposit</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </main>
    </div>
</body>
</html>

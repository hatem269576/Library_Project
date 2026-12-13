<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - Library Dashboard</title>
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
        .filter-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 20px 24px;
            margin-bottom: 24px;
        }
        .filter-form {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            gap: 16px;
        }
        .field-group { display: flex; flex-direction: column; gap: 6px; min-width: 200px; flex: 1; }
        .field-group label { font-size: 13px; font-weight: 600; color: #334155; }
        .field-group input {
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-size: 14px;
            background: #f8fafc;
        }
        .field-group input:focus {
            outline: none;
            background: #ffffff;
            border-color: #2563eb;
        }
        .create-btn {
            background: #2563eb;
            color: #ffffff;
            border: none;
            border-radius: 10px;
            padding: 11px 22px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            height: 41px;
        }
        .create-btn:hover { background: #1d4ed8; }
        .alert-error {
            background-color: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 14px;
            margin-bottom: 18px;
        }

        .reports-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }
        .report-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05);
        }
        .report-header {
            background: #0f172a;
            color: #ffffff;
            padding: 16px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .report-header h2 { font-size: 16px; font-weight: 700; }
        .report-duration {
            font-size: 12px;
            color: #cbd5e1;
            background: rgba(255, 255, 255, 0.1);
            padding: 4px 10px;
            border-radius: 999px;
        }
        .report-body { padding: 20px; }

        .main-metrics {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 18px;
        }
        .metric-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 14px 16px;
        }
        .metric-label { font-size: 12px; color: #64748b; margin-bottom: 4px; }
        .metric-value { font-size: 24px; font-weight: 700; color: #2563eb; }

        .details-list {
            list-style: none;
            border-top: 1px solid #f1f5f9;
            padding-top: 12px;
            margin-bottom: 14px;
        }
        .details-list li {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            font-size: 13px;
            border-bottom: 1px dashed #e2e8f0;
        }
        .details-list li:last-child { border-bottom: none; }
        .details-list span.label { color: #64748b; }
        .details-list span.val { font-weight: 600; color: #0f172a; }

        .top-books-title { font-size: 13px; font-weight: 700; color: #334155; margin-bottom: 8px; }
        .top-books-list { list-style: none; }
        .top-books-list li {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            padding: 6px 10px;
            background: #f8fafc;
            border-radius: 8px;
            margin-bottom: 6px;
        }
        .qty-pill {
            background: #dbeafe;
            color: #1d4ed8;
            font-weight: 600;
            font-size: 12px;
            padding: 2px 8px;
            border-radius: 999px;
        }
        .empty-report {
            background: #ffffff;
            border: 1px dashed #cbd5e1;
            border-radius: 12px;
            padding: 40px 20px;
            text-align: center;
            color: #64748b;
            font-size: 14px;
        }

        @media (max-width: 1024px) {
            .reports-grid { grid-template-columns: 1fr; }
        }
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
        <a href="{{ route('admin.wallets') }}" class="nav-item">
            <span class="nav-left"><span>💳</span><span>Payments &amp; Wallets</span></span>
        </a>

        <div class="sidebar-section-title">Extra Features</div>
        <a href="#" class="nav-item">
            <span class="nav-left"><span>🔔</span><span>Notifications</span></span>
            <span class="badge-soon">Soon</span>
        </a>
        <a href="{{ route('admin.reports') }}" class="nav-item active">
            <span class="nav-left"><span>📊</span><span>Reports</span></span>
        </a>
        <a href="#" class="nav-item">
            <span class="nav-left"><span>🌐</span><span>Language (EN / AR)</span></span>
            <span class="badge-soon">LTR</span>
        </a>
    </aside>

    <div class="main-wrapper">
        <header class="page-header">
            <h1 class="header-title">Library Reports</h1>
            <div class="user-pill">
                <span>👤</span>
                <span>{{ auth()->user()->name ?? 'admin' }}</span>
            </div>
        </header>

        <main class="content">
            @if ($errors->any())
                <div class="alert-error">{{ $errors->first() }}</div>
            @endif

            <div class="filter-card">
                <form class="filter-form" method="GET" action="{{ route('admin.reports') }}">
                    <div class="field-group">
                        <label for="start_date">Start Date</label>
                        <input
                            id="start_date"
                            type="date"
                            name="start_date"
                            value="{{ old('start_date', $startDate) }}"
                            required
                        >
                    </div>
                    <div class="field-group">
                        <label for="end_date">End Date</label>
                        <input
                            id="end_date"
                            type="date"
                            name="end_date"
                            value="{{ old('end_date', $endDate) }}"
                            required
                        >
                    </div>
                    <button type="submit" class="create-btn">Create The Report</button>
                </form>
            </div>

            @if ($reportReady)
                <div class="reports-grid">
                    @for ($i = 1; $i <= 2; $i++)
                        <section class="report-card">
                            <div class="report-header">
                                <h2>Borrowing &amp; Orders Report #{{ $i }}</h2>
                                <span class="report-duration">{{ $startDate }} → {{ $endDate }}</span>
                            </div>
                            <div class="report-body">
                                <div class="main-metrics">
                                    <div class="metric-box">
                                        <div class="metric-label">Books Borrowed</div>
                                        <div class="metric-value">{{ $booksBorrowedCount }}</div>
                                    </div>
                                    <div class="metric-box">
                                        <div class="metric-label">Orders Made</div>
                                        <div class="metric-value">{{ $ordersCount }}</div>
                                    </div>
                                </div>

                                <ul class="details-list">
                                    <li>
                                        <span class="label">Total Revenue</span>
                                        <span class="val">${{ number_format((float) $totalRevenue, 2) }}</span>
                                    </li>
                                    <li>
                                        <span class="label">Unique Borrowers</span>
                                        <span class="val">{{ $uniqueBorrowers }}</span>
                                    </li>
                                    <li>
                                        <span class="label">Orders Status (Preparing / Sent / Received)</span>
                                        <span class="val">{{ $statusCounts['preparing'] }} / {{ $statusCounts['sent'] }} / {{ $statusCounts['received'] }}</span>
                                    </li>
                                    <li>
                                        <span class="label">Payments (Paid / Pending)</span>
                                        <span class="val">{{ $paymentCounts['paid'] }} / {{ $paymentCounts['pending'] }}</span>
                                    </li>
                                </ul>

                                <div class="top-books-title">Most Borrowed Books in Duration</div>
                                @if ($topBooks->isEmpty())
                                    <p style="font-size: 13px; color: #64748b;">No borrowed books in this duration.</p>
                                @else
                                    <ul class="top-books-list">
                                        @foreach ($topBooks as $book)
                                            <li>
                                                <span>{{ $book['title'] }}</span>
                                                <span class="qty-pill">{{ $book['quantity'] }} borrowed</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                        </section>
                    @endfor
                </div>
            @else
                <div class="empty-report">
                    Select a start date and end date above, then click <strong>Create The Report</strong> to generate the reports.
                </div>
            @endif
        </main>
    </div>
</body>
</html>

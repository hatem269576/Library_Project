<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Dashboard</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        }

        body {
            background-color: #f3f6fa;
            color: #1e293b;
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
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

        .nav-item:hover {
            background-color: rgba(255, 255, 255, 0.06);
            color: #ffffff;
        }

        .nav-item.active {
            background-color: #2563eb;
            color: #ffffff;
            font-weight: 600;
        }

        .nav-left {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .badge-soon {
            font-size: 11px;
            padding: 2px 8px;
            border-radius: 999px;
            background-color: rgba(148, 163, 184, 0.18);
            color: #94a3b8;
        }

        /* Main Area */
        .main-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        /* Page Head with Search & Categories */
        .page-header {
            background-color: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 16px 28px 18px;
        }

        .header-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 14px;
        }

        .header-title {
            font-size: 20px;
            font-weight: 700;
            color: #0f172a;
        }

        .user-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            border-radius: 999px;
            border: 1px solid #e2e8f0;
            background-color: #f8fafc;
            font-size: 13px;
            font-weight: 500;
            color: #334155;
        }

        .search-section {
            max-width: 720px;
        }

        .search-bar-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .search-icon {
            position: absolute;
            left: 14px;
            color: #64748b;
            font-size: 15px;
            pointer-events: none;
        }

        .search-input {
            width: 100%;
            padding: 10px 40px 10px 40px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-size: 14px;
            color: #0f172a;
            background-color: #f8fafc;
            outline: none;
            transition: border-color 0.15s ease, background-color 0.15s ease, box-shadow 0.15s ease;
        }

        .search-input:focus {
            background-color: #ffffff;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        .clear-btn {
            position: absolute;
            right: 12px;
            background: none;
            border: none;
            color: #94a3b8;
            font-size: 16px;
            cursor: pointer;
            display: none;
        }

        .clear-btn:hover {
            color: #475569;
        }

        /* Category Pills Under Search Bar */
        .category-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
            margin-top: 10px;
        }

        .category-pill {
            border: 1px solid #dbeafe;
            background-color: #eff6ff;
            color: #2563eb;
            font-size: 12px;
            font-weight: 600;
            padding: 5px 12px;
            border-radius: 999px;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .category-pill:hover {
            background-color: #dbeafe;
        }

        .category-pill.active {
            background-color: #2563eb;
            border-color: #2563eb;
            color: #ffffff;
        }

        /* Content */
        .content {
            padding: 24px 28px;
        }

        /* Stat Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 24px;
        }

        .stat-card {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }

        .stat-label {
            font-size: 13px;
            color: #64748b;
            margin-bottom: 8px;
        }

        .stat-value {
            font-size: 28px;
            font-weight: 700;
            color: #0f172a;
        }

        /* Table Card */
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

        .table-responsive {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        thead th {
            padding: 14px 18px;
            font-size: 13px;
            font-weight: 600;
            color: #64748b;
            border-bottom: 1px solid #e2e8f0;
            background-color: #ffffff;
            white-space: nowrap;
        }

        tbody td {
            padding: 16px 18px;
            font-size: 14px;
            color: #334155;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tbody tr:hover {
            background-color: #f8fafc;
        }

        .cover-box {
            width: 44px;
            height: 54px;
            border-radius: 8px;
            background-color: #f1f5f9;
            border: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            font-size: 20px;
        }

        .cover-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .book-title {
            font-weight: 700;
            color: #0f172a;
        }

        .tag-list {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .tag-category {
            background-color: #eff6ff;
            color: #3b82f6;
            font-size: 12px;
            font-weight: 500;
            padding: 4px 10px;
            border-radius: 999px;
            white-space: nowrap;
        }

        .tag-stock {
            background-color: #dcfce7;
            color: #15803d;
            font-size: 12px;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 999px;
            white-space: nowrap;
            display: inline-block;
        }

        .description-cell {
            max-width: 280px;
            color: #475569;
            line-height: 1.45;
        }

        .empty-state {
            text-align: center;
            padding: 36px 20px;
            color: #64748b;
            font-size: 14px;
            display: none;
        }

        @media (max-width: 1024px) {
            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 768px) {
            body {
                flex-direction: column;
            }
            .sidebar {
                width: 100%;
            }
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar (Search Books / Categories and Categories removed) -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            <span>📚</span>
            <span>Library Admin</span>
        </div>

        <div class="sidebar-section-title">Library &amp; Books</div>
        <a href="{{ url('/admin/dashboard') }}" class="nav-item active">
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
        <a href="#" class="nav-item">
            <span class="nav-left"><span>💳</span><span>Payments &amp; Wallets</span></span>
            <span class="badge-soon">Soon</span>
        </a>

        <div class="sidebar-section-title">Extra Features</div>
        <a href="#" class="nav-item">
            <span class="nav-left"><span>🔔</span><span>Notifications</span></span>
            <span class="badge-soon">Soon</span>
        </a>
        <a href="#" class="nav-item">
            <span class="nav-left"><span>📊</span><span>Reports</span></span>
            <span class="badge-soon">Soon</span>
        </a>
        <a href="#" class="nav-item">
            <span class="nav-left"><span>🌐</span><span>Language (EN / AR)</span></span>
            <span class="badge-soon">LTR</span>
        </a>
    </aside>

    <!-- Main Content -->
    <div class="main-wrapper">
        <!-- Page Head with Search Bar + Categories Under Bar -->
        <header class="page-header">
            <div class="header-top">
                <h1 class="header-title">Home</h1>
                <div class="user-pill">
                    <span>👤</span>
                    <span>{{ auth()->user()->name ?? 'admin' }}</span>
                </div>
            </div>

            <div class="search-section">
                <form action="{{ url()->current() }}" method="GET" onsubmit="return false;">
                    <div class="search-bar-wrapper">
                        <span class="search-icon">🔍</span>
                        <input
                            type="text"
                            id="bookSearchInput"
                            name="search"
                            class="search-input"
                            placeholder="Search books by title..."
                            value="{{ request('search') }}"
                            autocomplete="off"
                        >
                        <button type="button" id="clearSearchBtn" class="clear-btn" title="Clear search">&times;</button>
                    </div>
                </form>

                <!-- Category Names Directly Under the Search Bar -->
                <div class="category-bar" id="categoryFilterBar">
                    <button type="button" class="category-pill active" data-category="all">
                        All Categories
                    </button>
                    @foreach($categories as $category)
                        <button
                            type="button"
                            class="category-pill"
                            data-category="{{ strtolower($category->name) }}"
                        >
                            {{ $category->name }}
                        </button>
                    @endforeach
                </div>
            </div>
        </header>

        <main class="content">
            @if(session('success'))
                <div id="successMessage" style="background:#dcfce7; color:#15803d; padding:12px 16px; border-radius:10px; margin-bottom:18px; transition: opacity 0.5s;">
                    {{ session('success') }}
                </div>

                <script>
                    setTimeout(function () {
                        const message = document.getElementById('successMessage');
                        message.style.opacity = '0';                  // fade out
                        setTimeout(() => message.remove(), 500);      // then remove it
                    }, 5000);
                </script>
            @endif

            <!-- Summary Stat Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-label">Available Books</div>
                    <div class="stat-value">{{ $books->count() }}</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Total Copies in Stock</div>
                    <div class="stat-value">{{ $books->sum('quantity') }}</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Categories</div>
                    <div class="stat-value">{{ $categories->count() }}</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Preparing Orders</div>
                    <div class="stat-value">{{ $preparingOrdersCount ?? 0 }}</div>
                </div>
            </div>

            <!-- Available Books Table -->
            <div class="table-card">
                <div class="table-card-header">
                    Available Books List (<span id="visibleBookCount">{{ $books->count() }}</span>)
                </div>

                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Cover</th>
                                <th>Book Title</th>
                                <th>Author</th>
                                <th>Categories</th>
                                <th>Available Qty</th>
                                <th>Price</th>
                                <th>Description</th>
                            </tr>
                        </thead>
                        <tbody id="booksTableBody">
                            @forelse($books as $book)
                                @php
                                    $bookCategories = $book->categories->pluck('name')->map(fn($c) => strtolower($c))->implode(',');
                                @endphp
                                <tr
                                    class="book-row"
                                    data-title="{{ strtolower($book->title) }}"
                                    data-author="{{ strtolower($book->author) }}"
                                    data-description="{{ strtolower($book->description ?? '') }}"
                                    data-categories="{{ $bookCategories }}"
                                >
                                    <td>
                                        <div class="cover-box">
                                            @if(!empty($book->image))
                                                <img src="{{ asset('storage/' . $book->image) }}" alt="{{ $book->title }}">
                                            @else
                                                📘
                                            @endif
                                        </div>
                                    </td>
                                    <td class="book-title">{{ $book->title }}</td>
                                    <td>{{ $book->author }}</td>
                                    <td>
                                        <div class="tag-list">
                                            @foreach($book->categories as $cat)
                                                <span class="tag-category">{{ $cat->name }}</span>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td>
                                        <span class="tag-stock">{{ $book->quantity }} in stock</span>
                                    </td>
                                    <td>{{ number_format($book->price, 2) }}</td>
                                    <td class="description-cell">
                                        {{ \Illuminate\Support\Str::limit($book->description, 85) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" style="text-align: center; padding: 32px; color: #64748b;">
                                        No books available.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div id="noResultsMessage" class="empty-state">
                    No books match your search or selected category.
                </div>
            </div>
        </main>
    </div>

    <script>
        (function () {
            const searchInput = document.getElementById('bookSearchInput');
            const clearBtn = document.getElementById('clearSearchBtn');
            const categoryButtons = document.querySelectorAll('.category-pill');
            const rows = document.querySelectorAll('.book-row');
            const countSpan = document.getElementById('visibleBookCount');
            const noResults = document.getElementById('noResultsMessage');

            let selectedCategory = 'all';

            function filterBooks() {
                const query = searchInput.value.trim().toLowerCase();
                clearBtn.style.display = query.length > 0 ? 'block' : 'none';

                let visibleCount = 0;

                rows.forEach(row => {
                    const title = row.dataset.title || '';
                    const categories = (row.dataset.categories || '').split(',').filter(Boolean);

                    const matchesSearch = !query || title.includes(query);

                    const matchesCategory = selectedCategory === 'all' ||
                        categories.includes(selectedCategory);

                    if (matchesSearch && matchesCategory) {
                        row.style.display = '';
                        visibleCount++;
                    } else {
                        row.style.display = 'none';
                    }
                });

                countSpan.textContent = visibleCount;
                noResults.style.display = (rows.length > 0 && visibleCount === 0) ? 'block' : 'none';
            }

            searchInput.addEventListener('input', filterBooks);

            clearBtn.addEventListener('click', () => {
                searchInput.value = '';
                filterBooks();
                searchInput.focus();
            });

            categoryButtons.forEach(btn => {
                btn.addEventListener('click', () => {
                    categoryButtons.forEach(b => b.classList.remove('active'));
                    btn.classList.add('active');
                    selectedCategory = btn.dataset.category;
                    filterBooks();
                });
            });
        })();
    </script>
</body>
</html>
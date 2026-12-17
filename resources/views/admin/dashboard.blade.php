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

        .add-category-btn {
            width: 28px;
            height: 28px;
            border-radius: 999px;
            border: 1px dashed #2563eb;
            background-color: #ffffff;
            color: #2563eb;
            font-size: 16px;
            font-weight: 700;
            line-height: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .add-category-btn:hover {
            background-color: #2563eb;
            color: #ffffff;
            border-style: solid;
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

        .book-row {
            cursor: pointer;
        }

        /* Modals */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.55);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            z-index: 1000;
        }

        .modal-overlay.open {
            display: flex;
        }

        .modal-box {
            background: #ffffff;
            border-radius: 14px;
            width: 100%;
            max-width: 560px;
            box-shadow: 0 24px 48px rgba(15, 23, 42, 0.25);
            overflow: hidden;
            animation: modalFadeIn 0.16s ease-out;
        }

        .modal-box.modal-sm {
            max-width: 400px;
        }

        @keyframes modalFadeIn {
            from { opacity: 0; transform: translateY(8px) scale(0.98); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        .modal-header {
            padding: 16px 22px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .modal-header h3 {
            font-size: 17px;
            font-weight: 700;
            color: #0f172a;
        }

        .modal-close {
            background: none;
            border: none;
            font-size: 22px;
            line-height: 1;
            color: #64748b;
            cursor: pointer;
            padding: 2px 6px;
            border-radius: 6px;
        }

        .modal-close:hover {
            background: #f1f5f9;
            color: #0f172a;
        }

        .modal-body {
            padding: 22px;
        }

        .book-detail-top {
            display: flex;
            gap: 18px;
            margin-bottom: 18px;
        }

        .book-detail-cover {
            width: 100px;
            height: 132px;
            border-radius: 10px;
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            font-size: 36px;
            flex-shrink: 0;
        }

        .book-detail-cover img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .book-detail-info h4 {
            font-size: 19px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 4px;
        }

        .book-detail-author {
            font-size: 14px;
            color: #64748b;
            margin-bottom: 10px;
        }

        .book-detail-meta {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
            margin-bottom: 10px;
        }

        .price-badge {
            background-color: #fef3c7;
            color: #92400e;
            font-size: 12px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 999px;
        }

        .book-detail-desc-label {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748b;
            margin-bottom: 6px;
        }

        .book-detail-desc {
            font-size: 14px;
            color: #334155;
            line-height: 1.6;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 12px 14px;
            max-height: 180px;
            overflow-y: auto;
        }

        .modal-footer {
            padding: 14px 22px;
            border-top: 1px solid #e2e8f0;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            background: #f8fafc;
        }

        .btn-secondary {
            background: #ffffff;
            color: #334155;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 9px 16px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-secondary:hover {
            background: #f1f5f9;
        }

        .btn-primary {
            background: #2563eb;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            padding: 9px 18px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        .modal-input {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-size: 14px;
            background: #f8fafc;
            outline: none;
        }

        .modal-input:focus {
            background: #ffffff;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        .modal-error {
            color: #dc2626;
            font-size: 12px;
            margin-top: 6px;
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
        <a href="{{ route('admin.wallets') }}" class="nav-item">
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
                    <button type="button" id="openAddCategoryBtn" class="add-category-btn" title="Add New Category">+</button>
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
                                    $bookPayload = [
                                        'title'       => $book->title,
                                        'author'      => $book->author,
                                        'description' => $book->description ?? 'No description provided.',
                                        'quantity'    => $book->quantity,
                                        'price'       => number_format((float) $book->price, 2),
                                        'image'       => !empty($book->image) ? asset('storage/' . $book->image) : null,
                                        'categories'  => $book->categories->pluck('name')->values()->all(),
                                    ];
                                @endphp
                                <tr
                                    class="book-row"
                                    data-title="{{ strtolower($book->title) }}"
                                    data-author="{{ strtolower($book->author) }}"
                                    data-description="{{ strtolower($book->description ?? '') }}"
                                    data-categories="{{ $bookCategories }}"
                                    data-book="{{ json_encode($bookPayload) }}"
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

    <!-- Book Details Modal -->
    <div id="bookDetailsModal" class="modal-overlay" aria-hidden="true">
        <div class="modal-box" role="dialog" aria-modal="true" aria-labelledby="modalBookTitle">
            <div class="modal-header">
                <h3>Book Details</h3>
                <button type="button" class="modal-close" data-close-modal="bookDetailsModal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="book-detail-top">
                    <div class="book-detail-cover" id="modalBookCover">📘</div>
                    <div class="book-detail-info">
                        <h4 id="modalBookTitle"></h4>
                        <div class="book-detail-author">by <span id="modalBookAuthor"></span></div>
                        <div class="book-detail-meta">
                            <span class="tag-stock" id="modalBookQty"></span>
                            <span class="price-badge" id="modalBookPrice"></span>
                        </div>
                        <div class="tag-list" id="modalBookCategories"></div>
                    </div>
                </div>
                <div class="book-detail-desc-label">Description</div>
                <div class="book-detail-desc" id="modalBookDescription"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" data-close-modal="bookDetailsModal">Close</button>
            </div>
        </div>
    </div>

    <!-- Add Category Modal -->
    <div id="addCategoryModal" class="modal-overlay {{ $errors->has('name') ? 'open' : '' }}" aria-hidden="{{ $errors->has('name') ? 'false' : 'true' }}">
        <div class="modal-box modal-sm" role="dialog" aria-modal="true" aria-labelledby="addCategoryModalTitle">
            <div class="modal-header">
                <h3 id="addCategoryModalTitle">Add New Category</h3>
                <button type="button" class="modal-close" data-close-modal="addCategoryModal">&times;</button>
            </div>
            <form method="POST" action="{{ route('admin.categories.store') }}">
                @csrf
                <div class="modal-body">
                    <label for="categoryNameInput" style="display:block; font-size:13px; font-weight:600; color:#334155; margin-bottom:6px;">
                        Category Name
                    </label>
                    <input
                        id="categoryNameInput"
                        type="text"
                        name="name"
                        class="modal-input"
                        value="{{ old('name') }}"
                        placeholder="e.g. Philosophy"
                        maxlength="100"
                        required
                    >
                    @error('name')
                        <div class="modal-error">{{ $message }}</div>
                    @enderror
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-secondary" data-close-modal="addCategoryModal">Cancel</button>
                    <button type="submit" class="btn-primary">Add Category</button>
                </div>
            </form>
        </div>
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

            // Book Details Modal
            const bookModal = document.getElementById('bookDetailsModal');
            const modalCover = document.getElementById('modalBookCover');
            const modalTitle = document.getElementById('modalBookTitle');
            const modalAuthor = document.getElementById('modalBookAuthor');
            const modalQty = document.getElementById('modalBookQty');
            const modalPrice = document.getElementById('modalBookPrice');
            const modalCategories = document.getElementById('modalBookCategories');
            const modalDescription = document.getElementById('modalBookDescription');

            function openModal(modal) {
                modal.classList.add('open');
                modal.setAttribute('aria-hidden', 'false');
            }

            function closeModal(modal) {
                modal.classList.remove('open');
                modal.setAttribute('aria-hidden', 'true');
            }

            rows.forEach(row => {
                row.addEventListener('click', () => {
                    const book = JSON.parse(row.dataset.book || '{}');
                    modalTitle.textContent = book.title || '';
                    modalAuthor.textContent = book.author || '';
                    modalQty.textContent = `${book.quantity ?? 0} in stock`;
                    modalPrice.textContent = `$${book.price ?? '0.00'}`;
                    modalDescription.textContent = book.description || 'No description provided.';

                    modalCover.innerHTML = '';
                    if (book.image) {
                        const img = document.createElement('img');
                        img.src = book.image;
                        img.alt = book.title || 'Book cover';
                        modalCover.appendChild(img);
                    } else {
                        modalCover.textContent = '📘';
                    }

                    modalCategories.innerHTML = '';
                    const cats = Array.isArray(book.categories) ? book.categories : [];
                    if (cats.length > 0) {
                        cats.forEach(cat => {
                            const span = document.createElement('span');
                            span.className = 'tag-category';
                            span.textContent = cat;
                            modalCategories.appendChild(span);
                        });
                    } else {
                        const span = document.createElement('span');
                        span.style.cssText = 'font-size:12px; color:#94a3b8;';
                        span.textContent = 'Uncategorized';
                        modalCategories.appendChild(span);
                    }

                    openModal(bookModal);
                });
            });

            // Add Category Modal
            const addCategoryModal = document.getElementById('addCategoryModal');
            const openAddCategoryBtn = document.getElementById('openAddCategoryBtn');
            const categoryNameInput = document.getElementById('categoryNameInput');

            openAddCategoryBtn.addEventListener('click', () => {
                openModal(addCategoryModal);
                setTimeout(() => categoryNameInput.focus(), 50);
            });

            document.querySelectorAll('[data-close-modal]').forEach(btn => {
                btn.addEventListener('click', () => {
                    const target = document.getElementById(btn.dataset.closeModal);
                    if (target) closeModal(target);
                });
            });

            [bookModal, addCategoryModal].forEach(modal => {
                modal.addEventListener('click', (e) => {
                    if (e.target === modal) closeModal(modal);
                });
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    closeModal(bookModal);
                    closeModal(addCategoryModal);
                }
            });
        })();
    </script>
</body>
</html>
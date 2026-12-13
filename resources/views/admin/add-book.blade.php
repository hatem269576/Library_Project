<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Book</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif; }
        body { background: #f3f6fa; color: #1e293b; display: flex; min-height: 100vh; }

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

        .main-wrapper { flex: 1; min-width: 0; }
        .page-header { background: #fff; border-bottom: 1px solid #e2e8f0; padding: 18px 28px; }
        .page-header h1 { font-size: 20px; color: #0f172a; }
        .content { padding: 24px 28px; }

        .form-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px; width: 100%; }
        .form-group { margin-bottom: 16px; }
        .form-layout { display: grid; grid-template-columns: 1fr 1fr 1.4fr; column-gap: 16px; }
        .description-group { grid-column: 3; grid-row: 1 / span 2; display: flex; flex-direction: column; }
        .description-group textarea { flex: 1; min-height: 120px; }
        .small-fields { grid-column: 1 / span 2; display: grid; grid-template-columns: 1fr 1fr 1.6fr; column-gap: 16px; align-items: start; }
        input[type="file"] { padding: 7px 8px; }
        label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: #334155; }
        input, textarea { width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 10px; font-size: 14px; background: #f8fafc; outline: none; }
        input:focus, textarea:focus { background: #fff; border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37,99,235,.12); }
        textarea { resize: vertical; }
        .checks { margin-top: 4px; display: flex; flex-wrap: wrap; gap: 14px; }
        .check { display: flex; align-items: center; gap: 6px; font-weight: 400; margin: 0; }
        .check input { width: auto; }
        .error { color: #dc2626; font-size: 12px; margin-top: 5px; }

        .btn { display: block; width: 100%; max-width: 360px; margin: 24px auto 0; background: #2563eb; color: #fff; border: none; border-radius: 10px; padding: 11px 28px; font-size: 14px; font-weight: 600; cursor: pointer; }
        .btn:hover { background: #1d4ed8; }
        .btn:disabled { opacity: .6; cursor: wait; }

        @media (max-width: 768px) {
            body { flex-direction: column; }
            .sidebar { width: 100%; }
            .form-layout, .small-fields { grid-template-columns: 1fr; }
            .description-group, .small-fields { grid-column: auto; grid-row: auto; }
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
        <a href="{{ route('admin.books.create') }}" class="nav-item active">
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

    <div class="main-wrapper">
        <header class="page-header">
            <h1>Add New Book</h1>
        </header>

        <main class="content">
            <div class="form-card">
                <form id="addBookForm" action="{{ route('admin.books.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="form-layout">
                        <div class="form-group">
                        <label for="title">Title</label>
                        <input type="text" id="title" name="title" value="{{ old('title') }}" maxlength="100" required>
                        @error('title') <div class="error">{{ $message }}</div> @enderror
                    </div>

                        <div class="form-group">
                        <label for="author">Author</label>
                        <input type="text" id="author" name="author" value="{{ old('author') }}" maxlength="100" required>
                        @error('author') <div class="error">{{ $message }}</div> @enderror
                    </div>

                        <div class="form-group description-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" rows="4" required>{{ old('description') }}</textarea>
                        @error('description') <div class="error">{{ $message }}</div> @enderror
                    </div>

                        <div class="small-fields">
                            <div class="form-group">
                            <label for="price">Price</label>
                            <input type="number" id="price" name="price" value="{{ old('price') }}" min="0.01" step="0.01" required>
                            @error('price') <div class="error">{{ $message }}</div> @enderror
                        </div>

                            <div class="form-group">
                            <label for="quantity">Quantity</label>
                            <input type="number" id="quantity" name="quantity" value="{{ old('quantity') }}" min="1" step="1" required>
                            @error('quantity') <div class="error">{{ $message }}</div> @enderror
                        </div>

                            <div class="form-group">
                        <label for="image">Book Photo (max 2 MB)</label>
                        <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" required>
                        @error('image') <div class="error">{{ $message }}</div> @enderror
                    </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Categories (choose at least one)</label>
                        <div class="checks">
                            @forelse($categories as $category)
                                <label class="check">
                                    <input type="checkbox" name="category_ids[]" value="{{ $category->id }}"
                                        @checked(in_array($category->id, old('category_ids', [])))>
                                    {{ $category->name }}
                                </label>
                            @empty
                                <span class="error">No categories in the database yet.</span>
                            @endforelse
                        </div>
                        @error('category_ids') <div class="error">{{ $message }}</div> @enderror
                    </div>

                    <button type="submit" class="btn" id="addBtn">Add</button>
                </form>
            </div>
        </main>
    </div>

    <script>
        // Prevents adding the same book twice by double-clicking
        document.getElementById('addBookForm').addEventListener('submit', function () {
            document.getElementById('addBtn').disabled = true;
        });
    </script>
</body>
</html>

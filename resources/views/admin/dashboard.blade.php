@extends('layouts.admin')

@section('title', 'Library Dashboard')
@section('page-title', 'Home')

@push('styles')
<style>
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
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
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        overflow: hidden;
    }
    .table-header {
        padding: 18px 22px;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .table-header h3 { font-size: 16px; color: #0f172a; }
    .table-wrap { overflow-x: auto; }
    table { width: 100%; border-collapse: collapse; text-align: left; }
    th, td { padding: 14px 18px; border-bottom: 1px solid #f1f5f9; font-size: 14px; vertical-align: middle; }
    th { background: #f8fafc; color: #475569; font-weight: 600; font-size: 13px; }
    tr:hover td { background: #f8fafc; }
    .book-thumb {
        width: 46px;
        height: 60px;
        object-fit: cover;
        border-radius: 6px;
        border: 1px solid #e2e8f0;
        background: #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }
    .cat-badge {
        display: inline-block;
        background: #eff6ff;
        color: #1d4ed8;
        padding: 3px 10px;
        border-radius: 999px;
        font-size: 12px;
        margin: 2px;
    }
    .qty-badge {
        display: inline-block;
        background: #ecfdf5;
        color: #047857;
        padding: 4px 10px;
        border-radius: 999px;
        font-weight: 600;
        font-size: 12px;
    }
    .empty-state {
        text-align: center;
        padding: 48px 20px;
        color: #64748b;
    }
</style>
@endpush

@section('content')
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Available Books</div>
            <div class="stat-value">{{ $totalBooks }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Total Copies in Stock</div>
            <div class="stat-value">{{ $totalCopies }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Categories</div>
            <div class="stat-value">{{ $totalCategories }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Preparing Orders</div>
            <div class="stat-value">{{ $pendingOrdersCount }}</div>
        </div>
    </div>

    <div class="table-card">
        <div class="table-header">
            <h3>Available Books List ({{ $books->count() }})</h3>
        </div>

        @if ($books->isEmpty())
            <div class="empty-state">
                No available books in the library right now.
            </div>
        @else
            <div class="table-wrap">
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
                    <tbody>
                        @foreach ($books as $book)
                            <tr>
                                <td>
                                    @if ($book->image)
                                        <img src="{{ asset('storage/' . $book->image) }}" alt="{{ $book->title }}" class="book-thumb">
                                    @else
                                        <div class="book-thumb">📘</div>
                                    @endif
                                </td>
                                <td><strong>{{ $book->title }}</strong></td>
                                <td>{{ $book->author }}</td>
                                <td>
                                    @forelse ($book->categories as $category)
                                        <span class="cat-badge">{{ $category->name }}</span>
                                    @empty
                                        <span style="color:#94a3b8;">Uncategorized</span>
                                    @endforelse
                                </td>
                                <td><span class="qty-badge">{{ $book->quantity }} in stock</span></td>
                                <td>{{ number_format((float) $book->price, 2) }}</td>
                                <td style="max-width: 260px; color: #475569;">
                                    {{ \Illuminate\Support\Str::limit($book->description, 70) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection

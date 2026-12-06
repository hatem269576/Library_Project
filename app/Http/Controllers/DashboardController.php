<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Order;

class DashboardController extends Controller
{
    public function index()
    {
        $books = Book::with('categories')
            ->where('quantity', '>', 0)
            ->latest()
            ->get();

        $totalBooks = $books->count();
        $totalCopies = $books->sum('quantity');
        $totalCategories = Category::count();
        $pendingOrdersCount = Order::where('borrowing_status', 'preparing')->count();

        return view('admin.dashboard', compact(
            'books',
            'totalBooks',
            'totalCopies',
            'totalCategories',
            'pendingOrdersCount'
        ));
    }
}

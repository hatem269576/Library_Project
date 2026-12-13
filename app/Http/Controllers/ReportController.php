<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');

        $reportReady = false;
        $ordersCount = 0;
        $booksBorrowedCount = 0;
        $totalRevenue = 0;
        $uniqueBorrowers = 0;
        $statusCounts = [
            'preparing' => 0,
            'sent'      => 0,
            'received'  => 0,
        ];
        $paymentCounts = [
            'paid'    => 0,
            'pending' => 0,
        ];
        $topBooks = collect();

        if ($request->filled('start_date') || $request->filled('end_date')) {
            $validated = $request->validate([
                'start_date' => 'required|date',
                'end_date'   => 'required|date|after_or_equal:start_date',
            ]);

            $startDate = $validated['start_date'];
            $endDate = $validated['end_date'];

            $orders = Order::with('books')
                ->whereBetween('created_at', [
                    Carbon::parse($startDate)->startOfDay(),
                    Carbon::parse($endDate)->endOfDay(),
                ])
                ->get();

            $ordersCount = $orders->count();
            $booksBorrowedCount = $orders->sum(
                fn (Order $order) => $order->books->sum('pivot.quantity')
            );
            $totalRevenue = $orders->sum('total_price');
            $uniqueBorrowers = $orders->pluck('user_id')->unique()->count();

            $statusCounts = [
                'preparing' => $orders->where('borrowing_status', 'preparing')->count(),
                'sent'      => $orders->where('borrowing_status', 'sent')->count(),
                'received'  => $orders->where('borrowing_status', 'received')->count(),
            ];

            $paymentCounts = [
                'paid'    => $orders->where('payment_status', 'paid')->count(),
                'pending' => $orders->where('payment_status', 'pending')->count(),
            ];

            $bookTotals = [];
            foreach ($orders as $order) {
                foreach ($order->books as $book) {
                    if (!isset($bookTotals[$book->id])) {
                        $bookTotals[$book->id] = [
                            'title'    => $book->title,
                            'quantity' => 0,
                        ];
                    }
                    $bookTotals[$book->id]['quantity'] += (int) $book->pivot->quantity;
                }
            }

            $topBooks = collect($bookTotals)
                ->sortByDesc('quantity')
                ->take(5)
                ->values();

            $reportReady = true;
        }

        return view('admin.reports', compact(
            'startDate',
            'endDate',
            'reportReady',
            'ordersCount',
            'booksBorrowedCount',
            'totalRevenue',
            'uniqueBorrowers',
            'statusCounts',
            'paymentCounts',
            'topBooks'
        ));
    }
}

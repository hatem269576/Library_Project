<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Order;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function getUserOrders()
    {
        /** @var User $user */
        $user = Auth::user();
        $orders = $user->orders()->with('books')->latest()->get();

        return response()->json([
            'orders' => $orders,
        ], 200);
    }

    public function confirmOrder(Request $request)
    {
        $validated = $request->validate([
            'location'   => 'nullable|string|max:255',
            'pay_method' => 'nullable|in:cash,card,e_wallet',
        ]);

        /** @var User $user */
        $user = Auth::user();
        $cart = $user->cart;

        if (!$cart) {
            return response()->json([
                'message' => 'Cart was not found!',
            ], 404);
        }

        $location = $validated['location'] ?? $user->location;
        $payMethod = $validated['pay_method'] ?? ($user->wallet?->pay_method ?? 'cash');

        $order = DB::transaction(function () use ($user, $cart, $location, $payMethod) {
            $order_books = $cart->books()->lockForUpdate()->get();

            if ($order_books->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => 'Cart is empty!',
                ]);
            }

            $total_price = 0;

            foreach ($order_books as $book) {
                if ($book->quantity < $book->pivot->quantity) {
                    throw ValidationException::withMessages([
                        'quantity' => "The requested quantity is not available for book: {$book->title}",
                    ]);
                }

                if (!$book->pivot->return_date) {
                    throw ValidationException::withMessages([
                        'return_date' => "Please set a return date for book: {$book->title}",
                    ]);
                }

                $return_date = Carbon::parse($book->pivot->return_date)->toDateString();

                if ($return_date <= today()->toDateString() || $return_date > today()->addDays(30)->toDateString()) {
                    throw ValidationException::withMessages([
                        'return_date' => "Invalid return date for book: {$book->title}",
                    ]);
                }

                $total_price += $book->price * $book->pivot->quantity;
            }

            $paymentStatus = 'pending';

            if ($payMethod !== 'cash') {
                /** @var \App\Models\User $user */
                $wallet = $user->wallet()->lockForUpdate()->first();

                if (!$wallet || $wallet->balance < $total_price) {
                    throw ValidationException::withMessages([
                        'balance' => 'Insufficient wallet balance.',
                    ]);
                }

                $wallet->decrement('balance', $total_price);
                $paymentStatus = 'paid';
            }

            $order = Order::create([
                'user_id'          => $user->id,
                'location'         => $location,
                'pay_method'       => $payMethod,
                'total_price'      => $total_price,
                'borrowing_status' => 'preparing',
                'payment_status'   => $paymentStatus,
            ]);

            foreach ($order_books as $book) {
                $order->books()->attach($book->id, [
                    'quantity'    => $book->pivot->quantity,
                    'return_date' => $book->pivot->return_date,
                    'price'       => $book->price,
                ]);
            }

            $cart->books()->detach();

            return $order;
        });

        return response()->json($order->load('books'), 200);
    }

    public function getAllOrders()
    {
        $orders = Order::with(['user:id,name,phone,location', 'books'])->latest()->get();

        return response()->json([
            'orders' => $orders,
        ], 200);
    }

    public function updateOrderStatus(Request $request, int $id)
    {
        $validated = $request->validate([
            'borrowing_status' => 'sometimes|in:preparing,sent,received',
            'payment_status'   => 'sometimes|in:pending,paid',
        ]);

        if (empty($validated)) {
            return response()->json([
                'message' => 'Please provide borrowing_status or payment_status.',
            ], 422);
        }

        $order = DB::transaction(function () use ($validated, $id) {
            $order = Order::with('books')->lockForUpdate()->find($id);

            if (!$order) {
                return null;
            }

            $newStatus = $validated['borrowing_status'] ?? $order->borrowing_status;

            if ($newStatus === 'preparing' && $order->borrowing_status !== 'preparing') {
                throw ValidationException::withMessages([
                    'borrowing_status' => 'Cannot revert an order back to preparing after it has been sent.',
                ]);
            }

            // Deduct stock once when moving from preparing -> sent
            if ($newStatus === 'sent' && $order->borrowing_status === 'preparing') {
                $books = Book::whereIn('id', $order->books->pluck('id'))
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                foreach ($order->books as $item) {
                    $book = $books->get($item->id);

                    if (!$book || $book->quantity < $item->pivot->quantity) {
                        throw ValidationException::withMessages([
                            'quantity' => "Insufficient stock for book: {$item->title}",
                        ]);
                    }

                    $book->decrement('quantity', $item->pivot->quantity);
                }
            }

            $order->update($validated);

            return $order->fresh(['user:id,name,phone,location', 'books']);
        });

        if (!$order) {
            return response()->json([
                'message' => 'Order not found!',
            ], 404);
        }

        return response()->json([
            'message' => 'Order updated successfully',
            'order'   => $order,
        ], 200);
    }
}

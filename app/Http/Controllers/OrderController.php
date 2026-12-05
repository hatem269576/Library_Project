<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function getUserOrder() {
        $orders = Auth::user()->orders;
        return response()->json([
            'orders' => $orders
        ], 200);
    }

    public function confirmOrder()
    {
        $user = Auth::user();
        $cart = $user->cart;

        if(!$cart)
        {
            return response()->json([
                'message' => 'Cart not found!'
            ], 404);
        }

        $cart_books = $cart->books;

        if($cart_books->isEmpty())
        {
            return response()->json([
                'message' => 'Cart is empty!'
            ], 400);
        }

        foreach($cart_books as $book)
        {
            if($book->quantity < $book->pivot->quantity)
            {
                return response()->json([
                    'message' => "The requested quantity is not available in stock. Maximum available: {$book->quantity}"
                ], 422);
            }

            $total_price += $book->price * $book->pivot->quantity;
        }

        $order = Order::create([
            'user_id' => $user->id,
            'total_price' => $total_price,
            'borrowing_status' => 'processing',
            'payment_status' => 'pending'
        ]);
    }
}

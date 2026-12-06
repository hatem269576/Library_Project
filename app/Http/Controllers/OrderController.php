<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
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

        $order = DB::transaction(function ()use ($user,$cart) {
             
            $order_books = $cart->books()->lockForUpdate()->get();

            if($order_books->isEmpty())
            {
                throw ValidationException::withMessages([
                    'cart' => 'Cart is empty!'
                ]);
            }

            $total_price = 0;

            foreach($order_books as $book)
            {
                if($book->quantity < $book->pivot->quantity)
                {
                    throw ValidationException::withMessages([
                        'quantity' => "The requested quantity is not available for book: {$book->title}"
                    ]);
                }

                if(!$book->pivot->return_date)
                {
                    throw ValidationException::withMessages([
                        'return_date' => "Please set a return date for book: {$book->title}"
                    ]);
                }

                $return_date = Carbon::parse($book->pivot->return_date)->toDateString();

                if($return_date <= today()->toDateString() || $return_date > today()->addDays(30)->toDateString())
                {
                    throw ValidationException::withMessages([
                        'return_date' => "Invalid return date for book: {$book->title}"
                    ]);
                }

                $total_price += $book->price * $book->pivot->quantity;
            }

            $order = Order::create([
                'user_id' => $user->id,
                'total_price' => $total_price,
                'borrowing_status' => 'processing',
                'payment_status' => 'pending'
            ]);

            foreach($order_books as $book)
            {
                $order->books()->attach($book->id,[
                    'quantity' => $book->pivot->quantity,
                    'return_date' => $book->pivot->return_date,
                    'price' => $book->price
                ]);
            }

            $cart->books()->detach();
            return $order;
        });

        return response()->json($order, 200);

    }

}

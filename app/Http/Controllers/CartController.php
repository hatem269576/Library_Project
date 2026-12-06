<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddToCartRequest;
use App\Http\Requests\EditCartBookRequest;
use App\Http\Requests\SetReturnDateRequest;
use App\Models\Book;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();
        $cart = $user->cart()->with('books.categories')->first();

        if(!$cart)
        {
            return response()->json([
                'message' => 'Cart not found!'
            ], 404);
        }

        return response()->json([
            'cart' => $cart
        ], 200);
    }

    public function addToCart(AddToCartRequest $request,$book_id)
    {
        /** @var User $user */
        $user = Auth::user();
        $cart = $user->cart()->firstOrCreate();
        $book = Book::where('id',$book_id)->first();

        if(!$book)
        {
            return response()->json([
                'message' => 'Book not found!'
            ], 404);
        }



        $cart_book = $cart->books()->where('book_id',$book_id)->first();
        
        if($cart_book)
        {
            $new_quantity = $request->quantity + $cart_book->pivot->quantity;

            if($new_quantity > $book->quantity)
            {
                return response()->json([
                    'message' => "The requested quantity is not available in stock. Maximum available: {$book->quantity}"
                ], 422);
            }

            $cart->books()->updateExistingPivot($book_id,['quantity'=>$new_quantity]);
        }

        else
        {
             $new_quantity = $request->quantity;

             if($new_quantity > $book->quantity)
            {
                return response()->json([
                    'message' => "The requested quantity is not available in stock. Maximum available: {$book->quantity}"
                ], 422);
            }

            $cart->books()->attach($book_id,['quantity'=>$request->quantity]);
        }

        return response()->json([
            'message' => 'Book added to cart successfully'
        ], 200);
    }

    public function removeFromCart($book_id)
    {
        /** @var User $user */
        $user = Auth::user();
        $cart = $user->cart;

        if(!$cart)
        {
            return response()->json([
                'message' => 'cart not found!'
            ], 404);
        }

        $cart_book = $cart->books()->where('book_id',$book_id)->first();

        if(!$cart_book)
        {
            return response()->json([
                'message' => 'Book not found in cart!'
            ], 404);
        }

        $cart->books()->detach($book_id);

        return response()->json([
            'message' => 'Book removed from cart successfully'
        ], 200);

    }

    public function clearCart()
    {
        /** @var User $user */
        $user = Auth::user();
        $cart = $user->cart;

        if(!$cart)
        {
            return response()->json([
                'message' => 'Cart not found!'
            ], 404);
        }

        if($cart->books->isEmpty())
        {
            return response()->json([
                'message' => 'Cart is already empty!'
            ], 200);
        }

        $cart->books()->detach();

        return response()->json([
            'message' => 'Cart cleared successfully'
        ], 200);
    }

    public function editQuantity(EditCartBookRequest $request,$book_id)
    {
        /** @var User $user */
        $user = Auth::user();
        $cart = $user->cart;
        $book = Book::where('id',$book_id)->first();

        if(!$book)
        {
            return response()->json([
                'message' => 'Book not found!'
            ], 404);
        }

        if(!$cart)
        {
            return response()->json([
                'message' => 'Cart not found!'
            ], 404);
        }

        $cart_book = $cart->books()->where('book_id',$book_id)->first();

        if(!$cart_book)
        {
            return response()->json([
                'message' => 'Book not found in cart!'
            ], 404);
        }

        if($request->quantity > $book->quantity)
        {
            return response()->json([
                'message' => "The requested quantity is not available in stock. Maximum available: {$book->quantity}"
            ], 422);
        }

        $cart->books()->updateExistingPivot($book_id,['quantity'=>$request->quantity]);
        
        return response()->json([
            'message' => 'Quantity edited successfully'
        ], 200);
    }

    public function setReturnDate(SetReturnDateRequest $request,$book_id)
    {
        /** @var User $user */
        $user = Auth::user();
        $cart = $user->cart;

        if(!$cart)
        {
             return response()->json([
                'message' => 'Cart not found!'
            ], 404);
        }

        $book = $cart->books()->where('book_id',$book_id)->first();

        if(!$book)
        {
            return response()->json([
                'message' => 'Book not found!'
            ], 404);
        }

        $cart->books()->updateExistingPivot($book_id,[
            'return_date' => $request->return_date
        ]);

        return response()->json([
            'message' => 'Return date added successfully'
        ], 200);
    }
}

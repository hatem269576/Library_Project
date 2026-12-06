<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();
        $favorites = $user->favoriteBooks()->with('categories')->get();

        return response()->json([
            'favorites' => $favorites,
        ], 200);
    }

    public function add(int $book_id)
    {
        $book = Book::find($book_id);

        if (!$book) {
            return response()->json([
                'message' => 'Book not found!',
            ], 404);
        }

        /** @var User $user */
        $user = Auth::user();
        $user->favoriteBooks()->syncWithoutDetaching([$book_id]);

        return response()->json([
            'message' => 'Book added to favorites',
        ], 200);
    }

    public function remove(int $book_id)
    {
        /** @var User $user */
        $user = Auth::user();
        $detached = $user->favoriteBooks()->detach($book_id);

        if ($detached === 0) {
            return response()->json([
                'message' => 'Book not found in favorites!',
            ], 404);
        }

        return response()->json([
            'message' => 'Book removed from favorites',
        ], 200);
    }
}

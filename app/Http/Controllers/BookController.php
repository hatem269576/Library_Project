<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookRequest;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function storeBook(StoreBookRequest $request) {
        $book = Book::create($request->validated());

        return response()->json([
            'message' => 'book added successfully',
            'book' => $book
        ], 201);
    }
}

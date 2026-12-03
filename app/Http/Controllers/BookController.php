<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookRequest;
use App\Models\Book;
use App\Models\Category;
use Exception;

class BookController extends Controller
{
    public function storeBook(StoreBookRequest $request)
    {
        $data = $request->validated();
        $categoryIds = $data['category_ids'];
        unset($data['category_ids']);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('books_photos', 'public');
        }

        $book = Book::create($data);
        $book->categories()->syncWithoutDetaching($categoryIds);

        return response()->json([
            'message' => 'book added successfully',
            'book'    => $book->load('categories'),
        ], 201);
    }

    public function getBooksByCategory(int $id) {
        $category = Category::findOrFail($id);

        $books = $category->books()->where('quantity', '>', 0)->get();

        return response()->json([
            'category' => $category->name,
            'books'    => $books,
        ], 200);
    }

    public function getBookByTitle(string $title) {

        try {
            $book = Book::where('title', '=', $title);
            return response()->json([
                'book' => $book
            ], 200);
        }
        catch(Exception $ex) {
            return response()->json([
                'message' => 'book was not found'
            ], 404);
        }
    }

    public function getAllBooks() {

        $books = Book::all();
        return response()->json([
            'books' => $books
        ], 200);
    }
}

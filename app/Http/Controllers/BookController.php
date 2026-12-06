<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookRequest;
use App\Models\Book;
use App\Models\Category;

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

    public function getBookByTitle(string $title)
    {
        $books = Book::with('categories')->where('title', 'like', "%{$title}%")->get();

        if ($books->isEmpty()) {
            return response()->json([
                'message' => 'book was not found',
            ], 404);
        }

        return response()->json([
            'books' => $books,
        ], 200);
    }

    public function getAllBooks() {

        $books = Book::with('categories')->get();
        return response()->json([
            'books' => $books
        ], 200);
    }

    public function show(int $id)
    {
        $book = Book::with('categories')->find($id);

        if (!$book) {
            return response()->json([
                'message' => 'book was not found',
            ], 404);
        }

        return response()->json([
            'book' => $book,
        ], 200);
    }
}

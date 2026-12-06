<?php

namespace App\Http\Controllers;

use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        return response()->json([
            'categories' => Category::all(),
        ], 200);
    }

    public function searchByName(string $name)
    {
        $categories = Category::with(['books' => function ($query) {
            $query->where('quantity', '>', 0);
        }])
            ->where('name', 'like', "%{$name}%")->get();

        if ($categories->isEmpty()) {
            return response()->json([
                'message' => 'category was not found',
            ], 404);
        }

        return response()->json([
            'categories' => $categories,
        ], 200);
    }
}

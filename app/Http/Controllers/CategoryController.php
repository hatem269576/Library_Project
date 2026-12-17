<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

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

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:categories,name',
        ]);

        Category::create($validated);

        return redirect()
            ->route('admin.dashboard')
            ->with('success', "Category \"{$validated['name']}\" added successfully.");
    }
}

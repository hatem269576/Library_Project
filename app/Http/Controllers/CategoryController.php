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

    public function storeApi($category_name)
    {
        $category = Category::where('name',$category_name)->first();

        if($category)
        {
            return response()->json([
                'message' => 'This category already exist!'
            ], 409);
        }

        Category::create([
            'name' => $category_name
        ]);

         return response()->json([
            'message' => 'Category added successfully',
            'category' => $category
        ], 201);
    }

    public function destroy($category_id)
    {
        $category = Category::findOrFail($category_id);
        
        $category->delete();

        return response()->json([
            'message' => 'category deleted successfully'
        ], 200);
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        return response()->json(Category::all());
    }

    public function products(Category $category)
    {
        return response()->json([
            'category' => $category,
            'products' => $category->products()->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|min:2|max:100',
        ]);

        $category = Category::create($data);

        return response()->json([
            'message' => 'category_created',
            'category' => $category,
        ], 201);
    }

    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name' => 'required|string|min:2|max:100',
        ]);

        $category->update($data);

        return response()->json([
            'message' => 'category_updated',
            'category' => $category,
        ]);
    }
}
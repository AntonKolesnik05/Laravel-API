<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => 'required|integer|exists:categories,id',
            'name' => 'required|string|min:2|max:150',
            'price' => 'required|integer|min:1',
        ]);

        $product = Product::create($data);

        return response()->json([
            'message' => 'product_created',
            'product' => $product,
        ], 201);
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'category_id' => 'sometimes|integer|exists:categories,id',
            'name' => 'sometimes|string|min:2|max:150',
            'price' => 'sometimes|integer|min:1',
        ]);

        $product->update($data);

        return response()->json([
            'message' => 'product_updated',
            'product' => $product,
        ]);
    }
}
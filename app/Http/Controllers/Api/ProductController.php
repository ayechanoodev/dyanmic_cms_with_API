<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductDetailResource;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function productsByCategoryId(Request $request)
    {
        $opts = $request->all();
        $query = Product::query();

        if (array_key_exists('category_id', $opts)) {
            $query->where('main_category_id', $opts['category_id']);
        }

        return response()->json([
            'data'   => ProductDetailResource::collection($query->get()),
            'status' => true,
        ]);
    }

    public function detail($id)
    {
        $product = Product::find($id);

        return response()->json([
            'data'   => new ProductDetailResource($product),
            'status' => true,
        ]);
    }

    public function productSearch(Request $request)
    {
        // Validate the request data
        $validated = $request->validate([
            'search_key' => 'required|string|max:255',
            'category_id' => 'required|integer|exists:main_categories,id',
        ]);

        // Perform the query
        $query = Product::query();

        // Filter by category_id
        if ($request->filled('category_id')) {
            $query->where('main_category_id', $request->category_id);
        }

        // Apply search logic if search_key is provided
        if ($request->filled('search_key')) {
            $searchKey = $request->search_key;
            $query->where(function ($q) use ($searchKey) {
                $q->where('name', 'LIKE', "%{$searchKey}%")
                    ->orWhere('cover_title_en', 'LIKE', "%{$searchKey}%")
                    ->orWhere('cover_title_mm', 'LIKE', "%{$searchKey}%")
                    ->orWhere('overview', 'LIKE', "%{$searchKey}%")
                ;
            });
        }

        $products = $query->get();

        // Check if products were found
        if ($products->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => "No products matched your search criteria."
            ], 404);
        }

        // Return the results using the resource collection
        return response()->json([
            'success' => true,
            'data' => ProductResource::collection($products)
        ]);
    }
}
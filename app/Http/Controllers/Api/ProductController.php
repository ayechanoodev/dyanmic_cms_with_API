<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductSearchApiRequest;
use App\Http\Resources\ProductDetailResource;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends BaseController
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

    public function productSearch(ProductSearchApiRequest $request)
    {
        $query = Product::query();

        if ($request->filled('category_id')) {
            $query->where('main_category_id', $request->category_id);
        }

        if ($request->filled('search_key')) {
            $searchKey = $request->search_key;
            $query->where(function ($q) use ($searchKey): void {
                $q->where('name', 'LIKE', "%{$searchKey}%")
                    ->orWhere('cover_title_en', 'LIKE', "%{$searchKey}%")
                    ->orWhere('cover_title_mm', 'LIKE', "%{$searchKey}%")
                    ->orWhere('overview', 'LIKE', "%{$searchKey}%");
            });
        }

        $products = $query->get();

        if ($products->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No products matched your search criteria.',
            ], 404);
        }

        return $this->response_with_paganated($query, $request, 'App\Http\Resources\ProductDetailResource');
    }
}

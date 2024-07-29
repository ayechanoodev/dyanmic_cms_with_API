<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\ProductSearchApiRequest;
use App\Http\Resources\ProductDetailResource;
use App\Models\MainCategory;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends BaseController
{
    public function productsByCategoryId(Request $request)
    {
        $opts = $request->all();
        $query = Product::query();


        if (array_key_exists('category_id', $opts)) {
            $query->where('main_category_id', $opts['category_id'])
                ->orwhereHas('applications', function($q) use($opts){
                    $q->where('main_category_id', $opts['category_id']);
                });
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
        $main_category = null;

        if ($request->filled('category_id')) {
            $query->where('main_category_id', $request->category_id)
                ->orWhereHas('applications', function($q) use ($request){
                    $q->where('main_category_id', $request->category_id);
                });


            $main_category = MainCategory::where('id', $request->category_id)->first();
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

        $page = $request->page ?? 1;
        $limit = $request->limit ?? 10;

        $results = $query->paginate($limit);
        $data = ProductDetailResource::collection($results);

        if (! $results) {
            return $this->response_with_error(204, 'No Record Found in Database');
        }

        $main_category_data = $main_category ? [
            'id'   => $main_category->id,
            'name' => $main_category->name,
            'slug' => $main_category->slug,
        ] : null;

        $response_data = [
            'total'         => $results->total(),
            'main_category' => $main_category_data,
            'per_page'      => $results->perPage(),
            'current_page'  => $results->currentPage(),
            'total_pages'   => $results->lastPage(),
            'can_load_more' => $results->total() === 0 || $page >= $results->total() ? false : true,
            'data'          => $data,
        ];

        return response()->json($response_data, 200);
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public  function productsByCategoryId(Request $request)
    {

        $opts = $request->all();
        $query = Product::query();

        if(array_key_exists('category_id', $opts)){
              $query->where('main_category_id', $opts['category_id']);
        }

        return response()->json([
            'data' => ProductResource::collection($query->get()),
            'status' => true
        ]);
    }
}

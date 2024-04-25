<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\MainCategoryresource;
use App\Models\MainCategory;
use App\Models\Type;
use Illuminate\Http\Request;

class FrontEndController extends Controller
{

    /**
     * Display a listing of types.
     */
    public  function getTypes()
    {
        $list = Type::get();
        return response()->json($list);
    }
    /**
     * Display a listing of the resource.
     */
    public  function getMaincategories(Request $request)
    {
        $opt = $request->all();

        $categories = MainCategory::where('type_id', $opt['type_id'])
                ->whereNull('parent_id')
                ->get();

        return response()->json(MainCategoryresource::collection($categories));

    }

    public  function getSubCategories(Request $request){
        $opts = $request->all();
        $list = MainCategory::where('parent_id', $opts['category_id'])->get();
        return response()->json($list);
    }

    public  function checkSubCategoryExist($model)
    {
        return count($model->children()) > 0 ? true: false;
    }
}

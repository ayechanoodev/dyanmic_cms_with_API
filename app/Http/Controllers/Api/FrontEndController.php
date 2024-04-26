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

    public function getCategoryBySlug(Request $request){


        $request->validate([
            'parent_slug' => 'string',
            'slug' => 'string|required',
        ]);

        $opts = $request->all();
        $query = MainCategory::query();
        if(array_key_exists('slug', $opts) && !is_null($opts['slug'])){
            $query->where('slug', 'like', "%{$opts['slug']}%");
        }
        if(array_key_exists('parent_slug', $opts) && !is_null($opts['parent_slug'])){
            $query->whereHas('parent', function($q) use ($opts){
                return $q->where('slug', 'like', "%{$opts['parent_slug']}%");
            });
        }
        $data = $query->first();
        if($data){
             return response()->json(
                 [
                     'data' => [
                         'id' => $data->id,
                         'slug' => $data->slug
                     ],
                     'status' => true
                 ]
             );
        }else{
            return [
                'data' => null,
                'status' => false
            ];
        }

    }

    public  function checkSubCategoryExist($model)
    {
        return count($model->children()) > 0 ? true: false;
    }
}

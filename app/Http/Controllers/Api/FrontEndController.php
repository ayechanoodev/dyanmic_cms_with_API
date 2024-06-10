<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\EnquirieCategoryApiRequest;
use App\Http\Resources\MainCategoryresource;
use App\Models\MainCategory;
use App\Models\Type;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FrontEndController extends BaseController
{
    /**
     * Display a listing of types.
     */
    public function getTypes()
    {
        $list = Type::get();

        return response()->json($list);
    }

    /**
     * Display a listing of the resource.
     */
    public function getMaincategories(Request $request)
    {
        $opt = $request->all();

        $cat = MainCategory::where('type_id', $opt['type_id'])
            ->whereNull('parent_id')
            ->first();

        return response()->json([
            'data'   => new MainCategoryresource($cat),
            'status' => true,
        ]);
    }

    public function getSubCategories(Request $request)
    {
        $opts = $request->all();
        $list = MainCategory::where('parent_id', $opts['category_id'])->get();

        return response()->json([
            'data'   => $list,
            'status' => true,
        ]);
    }

    public function getCategoryBySlug(Request $request)
    {
        $request->validate([
            'parent_slug' => 'string',
            'slug'        => 'string|required',
        ]);

        $opts = $request->all();
        $query = MainCategory::query();
        if (array_key_exists('slug', $opts) && ! is_null($opts['slug'])) {
            $query->where('slug', '=', "{$opts['slug']}");
        }
        if (array_key_exists('parent_slug', $opts) && ! is_null($opts['parent_slug'])) {
            $query->whereHas('parent', fn ($q) => $q->where('slug', '=', "{$opts['parent_slug']}"));
        }
        $data = $query->first();
        if ($data) {
            return response()->json(
                [
                    'data' => [
                        'id'   => $data->id,
                        'slug' => $data->slug,
                    ],
                    'status' => true,
                ]
            );
        } else {
            return [
                'data'   => null,
                'status' => false,
            ];
        }
    }

    public function checkSubCategoryExist($model)
    {
        return count($model->children()) > 0 ? true : false;
    }

    public function getNavlist(Request $request)
    {
        try {
            $data = DB::select('
                select main_categories.*,
                (select count(distinct c1.id)
                from main_categories as c1 where c1.parent_id = main_categories.id )
                as ChildCount from main_categories');

            $data = $this->recurse($data);

            $final_data = [...$data, ...config('helper.extra_nav')];

            return response()->json([
                'data'   => $final_data,
                'msg'    => 'success',
                'status' => true,
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'something went worng'], 500);
        }
    }

    public function recurse($categories, $parent = null, $level = 0)
    {
        $ret = [];
        foreach ($categories as $index => $category) {
            if ($category->parent_id === $parent) {
                $ret[$category->slug] = [
                    'slug'    => $category->slug,
                    'type_id' => $category->type_id,
                    'label'   => [
                        'en' => $category->nav_en_title,
                        'mm' => $category->nav_mm_title,
                    ],
                    'children' => []];
                if ($category->ChildCount > 0) {
                    $ret[$category->slug]['children'] = $this->recurse($categories, $category->id, $level + 1);
                } else {
                    $ret[$category->slug]['children'] = null;
                }
            }
        }

        return $ret;
    }

    public function getEnquirieCategory(EnquirieCategoryApiRequest $request){
        $query = MainCategory::query()->wherehas('products');
        if ($request->filled('search')) {
            $search = $request->get('search');
            foreach ($query->getModel()->getFillable() as $field) {
                $query->orWhere($field, 'like', "%{$search}%");
            }
        }
        $query->when(
            isset($request->sort_by) && isset($request->sort_type),
            fn ($q) => $q->orderBy($request->sort_by, $request->sort_type),
            fn ($q) => $q->latest('created_at')
        );

        return $this->response_with_paganated($query, $request, 'App\Http\Resources\EnquirieCategoryListResource');

    }

}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\GoodToKnowApiRequest;
use App\Http\Resources\GoodToKnowResource;
use App\Models\GoodToKnow;
use Illuminate\Http\Request;

class GoodToKnowController extends BaseController
{
    /**
     * Display a listing of the resource.
     */
    public function index(GoodToKnowApiRequest $request)
    {
        $query = GoodToKnow::query();
        if ($request->filled('search')) {
            $search = $request->get('search');
            foreach ($query->getModel()->getFillable() as $field) {
                $query->orWhere($field, 'like', "%{$search}%");
            }
        }
        // if ($request->filled('search_query')) {
        //     $searchQuery = $request->search_query;
        //     $query->where(function ($q) use ($searchQuery) {
        //         $q->where('cover_title_en', 'like', "%{$searchQuery}%")
        //             ->orWhere('cover_title_mm', 'like', "%{$searchQuery}%")
        //             ->orWhere('cover_desc_en', 'like', "%{$searchQuery}%")
        //             ->orWhere('cover_desc_mm', 'like', "%{$searchQuery}%")
        //             ->orWhere('main_title_en', 'like', "%{$searchQuery}%")
        //             ->orWhere('main_title_mm', 'like', "%{$searchQuery}%")
        //             ->orWhere('main_desc_en', 'like', "%{$searchQuery}%")
        //             ->orWhere('main_desc_mm', 'like', "%{$searchQuery}%")
        //             ->orWhere('slug', 'like', "%{$searchQuery}%");
        //     });
        // }

        $query->when(
            isset($request->sort_by) && isset($request->sort_type),
            fn ($q) => $q->orderBy($request->sort_by, $request->sort_type),
            fn ($q) => $q->latest('created_at')
        );

        $query->where('is_active', true);

        return $this->response_with_paganated($query, $request, 'App\Http\Resources\GoodToKnowListResource');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): void
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(GoodToKnow $goodToKnow)
    {
        if (! $goodToKnow) {
            return $this->response_with_error(204, 'No Data Found');
        }

        return $this->response_with_success('success', new GoodToKnowResource($goodToKnow));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): void
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): void
    {
        //
    }
}

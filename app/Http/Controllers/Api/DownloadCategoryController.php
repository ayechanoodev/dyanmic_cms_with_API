<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\DownloadCategoryApiRequest;
use App\Models\DownloadCategory;
use Illuminate\Http\Request;

class DownloadCategoryController extends BaseController
{
    /**
     * Display a listing of the resource.
     */
    public function index(DownloadCategoryApiRequest $request)
    {
        $query = DownloadCategory::query()->with(['parent']);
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

        return $this->response_with_paganated($query, $request, 'App\Http\Resources\DownloadCategoryListResource');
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
    public function show(DownloadCategory $downloadCategory): void
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, DownloadCategory $downloadCategory): void
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DownloadCategory $downloadCategory): void
    {
        //
    }
}

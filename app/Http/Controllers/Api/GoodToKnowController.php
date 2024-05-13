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

        if (isset($request->sort_by) && isset($request->sort_type)) {
            $query = $query->orderBy($request->sort_by, $request->sort_type);
        } else {
            $query = $query->latest();
        }

        return $this->response_with_paganated($query, $request, 'App\Http\Resources\GoodToKnowResource');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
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
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

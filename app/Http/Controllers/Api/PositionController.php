<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\PositionApiRequest;
use App\Models\Position;
use Illuminate\Http\Request;

class PositionController extends BaseController
{
    /**
     * Display a listing of the resource.
     */
    public function index(PositionApiRequest $request)
    {
        $query = Position::query();

        return $this->response_with_paganated($query, $request, 'App\Http\Resources\SimpleResource');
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
    public function show(string $id): void
    {
        //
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

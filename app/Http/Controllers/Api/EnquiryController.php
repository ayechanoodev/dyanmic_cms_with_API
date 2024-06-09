<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\EnquiryRequest;
use App\Models\Enquiry;
use Illuminate\Http\Request;

class EnquiryController extends BaseController
{
    /**
     * Display a listing of the resource.
     */
    public function index(): void
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    // public function store(EnquiryRequest $request): void
    public function store(EnquiryRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('attachment')) {
            $path = $this->saveStorage($request);
        }
        $data['attachment'] = $path;
        // dd($request->toArray());
        $enquiry = Enquiry::create($data);

        // Return a JSON response
        return response()->json([
            'message' => 'Enquiry successfully created.',
            'data'    => $enquiry,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Enquiry $enquiry): void
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Enquiry $enquiry): void
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Enquiry $enquiry): void
    {
        //
    }
}

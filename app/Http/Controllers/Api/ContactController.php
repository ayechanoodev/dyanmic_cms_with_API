<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\ContactApiRequest;
use App\Http\Resources\ContactResource;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends BaseController
{
    /**
     * Display a listing of the resource.
     */
    public function index(ContactApiRequest $request)
    {
        dd(Contact::with('footer')->get());
        $query = Contact::query();

        $query->when(
            isset($request->sort_by) && isset($request->sort_type),
            fn ($q) => $q->orderBy($request->sort_by, $request->sort_type),
            fn ($q) => $q->latest('created_at')
        );

        return $this->response_with_paganated($query, $request, 'App\Http\Resources\ContactResource');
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
    public function show(Contact $contact): void
    {
        // if (! $contact) {
        //     return $this->response_with_error(204, 'No Data Found');
        // }

        // return $this->response_with_success('success', new ContactResource($contact));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Contact $contact): void
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Contact $contact): void
    {
        //
    }
}

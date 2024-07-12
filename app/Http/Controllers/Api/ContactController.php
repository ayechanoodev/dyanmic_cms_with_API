<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\ContactApiRequest;
use App\Http\Resources\ContactResource;
use App\Models\Contact;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class ContactController extends BaseController
{
    /**
     * Display a listing of the resource.
     */
    public function index(ContactApiRequest $request)
    {
        $query = Contact::query()->with('footer');
        $siteSetting = SiteSetting::
        select('contact_us_footer_title_en',
            'contact_us_sub_title_en',
            'contact_us_sub_title_mm',
            'contact_us_footer_desc_en',
            'contact_us_footer_desc_mm',
            'contact_us_footer_action',
            'contact_us_footer_image', 'contact_us_footer_action_title_en','contact_us_footer_action_title_mm')

            ->first();






        $footer = $siteSetting ? [
            'contact_us_footer_title' => [
                'contact_us_footer_title_en' => $siteSetting->contact_us_footer_title_en,
                'contact_us_footer_title_mm' => $siteSetting->contact_us_footer_title_mm,
            ],
            'contact_us_footer_sub_title' => [
                'contact_us_footer_sub_title_en' => $siteSetting->contact_us_sub_title_en,
                'contact_us_footer_sub_title_mm' => $siteSetting->contact_us_sub_title_mm,
            ],
            'contact_us_footer_desc' => [
                'contact_us_footer_desc_en' => $siteSetting->contact_us_footer_desc_en,
                'contact_us_footer_desc_mm' => $siteSetting->contact_us_footer_desc_mm,
            ],
            'action' => [
                'title' => [
                    'en' => $siteSetting->contact_us_footer_action_title_en,
                    'mm' => $siteSetting->contact_us_footer_action_title_mm ?? $siteSetting->contact_us_footer_action_title_en,
                ],
                'is_internal'  => strpos($siteSetting->contact_us_footer_action, config('app.url')) !== false,
                'link' => $siteSetting->contact_us_footer_action
            ],
            'contact_us_footer_image'  => $siteSetting->contact_us_footer_image ? url('storage/'.$siteSetting->contact_us_footer_image) : null,
        ] : null;

        $query->when(
            isset($request->sort_by) && isset($request->sort_type),
            fn ($q) => $q->orderBy($request->sort_by, $request->sort_type),
            fn ($q) => $q->latest('created_at')
        );

        $page = $request->page ?? 1;
        $limit = $request->limit ?? 10;

        $results = $query->paginate($limit);
        $data = ContactResource::collection($results);

        if (! $results) {
            return $this->response_with_error(204, 'No Record Found in Database ');
        }

        return response()->json([
            'total'         => $results->total(),
            'per_page'      => $results->perPage(),
            'current_page'  => $results->currentPage(),
            'total_pages'   => $results->lastPage(),
            'footer'        => $footer,
            'can_load_more' => $results->total() === 0 || $page >= $results->total() ? false : true,
            'data'          => $data,
        ], 200);

        // return $this->response_with_paganated($query, $request, 'App\Http\Resources\ContactResource');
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

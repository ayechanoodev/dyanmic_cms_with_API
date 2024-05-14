<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PageResource;
use App\Models\Page;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function getPage(Request $request)
    {

        $opts = $request->all();

        $page = Page::where('main_category_id', $opts['category_id'])->first();

        if (! $page) {
            return response()->json(['data' => null, 'status' => false]);
        }

        return response()->json(['data' => new PageResource($page), 'status' => true]);

    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

class BaseController extends Controller
{
    public function response_with_success(string $message, $data = null)
    {
        $response = [
            'success' => true,
            'message' => $message,
        ];

        if (! empty($data)) {
            $response['data'] = $data;
        }

        return response()->json($response, 200);
    }

    public function response_with_error(int $status, string $message, $data = null)
    {
        $response = [
            'success' => false,
            'message' => $message,
        ];
        if (! empty($data)) {
            $response['data'] = $data;
        }

        return response()->json($response, $status);
    }

    public function response_with_paganated($query, $request, $resource)
    {
        if (! $request->page) {
            $page = 1;
        } else {
            $page = $request->page;
        }

        if (! $request->limit) {
            $limit = 1;
        } else {
            $limit = $request->limit;
        }

        $results = $query->paginate($request->limit);
        $totalPages = ceil($results->total() / $limit);

        if (! $results->total()) {
            return $this->response_with_error(204, 'No GoodToKnow Record Found in Database ');
        }

        return response()->json([
            'total' => $results->total(),
            'can_load_more' => $results->total() == 0 || $page >= $totalPages ? false : true,
            'data' => $resource::collection($results),
        ], 200);
    }
}

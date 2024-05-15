<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Str;

class BaseController extends Controller
{
    protected function response_with_success(string $message, $data = null)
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

    protected function response_with_error(int $status, string $message, $data = null)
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

    protected function response_with_paganated($query, $request, $resource)
    {
        $page = $request->page ?? 1;
        $limit = $request->limit ?? 10;

        $results = $query->paginate($limit);
        $data = $resource::collection($results);
        if (! $results->total()) {
            return $this->response_with_error(204, 'No GoodToKnow Record Found in Database ');
        }

        return response()->json([
            'total' => $results->total(),
            'can_load_more' => $results->total() == 0 || $page >= $results->total() ? false : true,
            'data' => $data,
            'total' => $results->total(),
            'count' => $results->count(),
            'per_page' => $results->perPage(),
            'current_page' => $results->currentPage(),
            'total_pages' => $results->lastPage(),
        ], 200);
    }

    protected function toMmPhoneNo($englishPhoneNumber)
    {
        // Assuming English phone numbers are in format XXX-XXX-XXXX
        $phoneNumberArray = explode('-', $englishPhoneNumber);
        $myanmarPhoneNumber = '';

        foreach ($phoneNumberArray as $segment) {
            $myanmarSegment = '';
            foreach (str_split($segment) as $digit) {
                $myanmarSegment .= Str::replaceArray($digit, ['၀', '၁', '၂', '၃', '၄', '၅', '၆', '၇', '၈', '၉'], $digit);
            }
            $myanmarPhoneNumber .= $myanmarSegment.'-';
        }

        return rtrim($myanmarPhoneNumber, '-');
    }
}

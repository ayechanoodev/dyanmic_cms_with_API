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
            'status_code' => $status,
            'success'     => false,
            'message'     => $message,
        ];
        if (! empty($data)) {
            $response['data'] = $data;
        }

        return response()->json($response);
    }

    protected function response_with_paganated($query, $request, $resource)
    {
        $page = $request->page ?? 1;
        $limit = $request->limit ?? 10;

        $results = $query->paginate($limit);
        $data = $resource::collection($results);
        if (! $results) {
            return $this->response_with_error(204, 'No Record Found in Database ');
        }

        return response()->json([
            'total'         => $results->total(),
            'per_page'      => $results->perPage(),
            'current_page'  => $results->currentPage(),
            'total_pages'   => $results->lastPage(),
            'can_load_more' => $results->total() === 0 || $page >= $results->total() ? false : true,
            'data'          => $data,

        ], 200);
    }

    protected function saveStorage($request)
    {
        $file = $request->file('attachment');
        $extension = $file->getClientOriginalExtension();

        if (in_array($extension, ['jpg', 'jpeg', 'png', 'svg'])) {
            $directory = 'public/file/image';
        } elseif (in_array($extension, ['pdf', 'xls', 'xlsx'])) {
            $directory = 'public/file/pdf';
        } else {
            $directory = 'public/file/';
            // return response()->json(['message' => 'Unsupported file type'], 400);
        }

        // Store the file and get its path
        return $file->storeAs($directory, time().'.'.$extension);
    }

    protected function toMmPhoneNo($englishPhoneNumber)
    {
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

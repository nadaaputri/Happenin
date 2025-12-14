<?php

namespace App\Traits;

/*Trait adalah fitur dari PHP yang memungkinkan kita untuk
biasanya digunakan untuk menstandardisasi format response API*/
trait ApiResponse
{
    //digunakan saat requestnya berhasil
    protected function apiSuccess($data, $message = null, $code = 200)
    {
        return response()->json([
            'status' => 'success',
            'message' => $message,
            'data' => $data,
        ], $code);
    }

    //digunakan jika terjadi error
    protected function apiError($message, $code = 400, $errors = null)
    {
        $response = [
            'status' => 'error',
            'message' => $message,
        ];

        if ($errors) {
            $response['errors'] = $errors;
        }

        return response()->json($response, $code);
    }

    //untuk pagination
    protected function apiPaginated($resource, $message = null, $code = 200)
    {
        return response()->json([
            'status' => 'success',
            'message' => $message,
            'data' => $resource->items(),
            'pagination' => [
                'current_page' => $resource->currentPage(),
                'last_page' => $resource->lastPage(),
                'per_page' => $resource->perPage(),
                'total' => $resource->total(),
            ],
        ], $code);
    }
}

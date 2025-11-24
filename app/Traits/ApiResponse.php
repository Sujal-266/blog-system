<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;

trait ApiResponse
{
    public function successResponse($data = [], $messageKey = null, $code = 200)
{
    $message = $messageKey ? __('messages.' . $messageKey) : 'Success';
    return response()->json([
        'success' => true,
        'message' => $message,
        'data' => $data
    ], $code);
}

public function errorResponse($messageKey = null, $code = 400, $errors = [])
{
    $message = $messageKey ? __('messages.' . $messageKey) : 'Error';
    return response()->json([
        'success' => false,
        'message' => $message,
        'errors' => $errors
    ], $code);
}
}
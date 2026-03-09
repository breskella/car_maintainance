<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;

trait ApiResponse
{
    /**
     * Return a standardized success JSON response.
     *
     * @param mixed  $data
     * @param string $message
     * @param int    $code
     * @return \Illuminate\Http\JsonResponse
     */
    public function success($data = null, string $message = 'Success', int $code = 200): JsonResponse
    {
        return response()->json([
            'status'  => 'success',
            'message' => $message,
            'data'    => $data,
        ], $code);
    }

    /**
     * Return a standardized error JSON response.
     *
     * @param string $message
     * @param mixed  $data
     * @param int    $code
     * @return \Illuminate\Http\JsonResponse
     */
    public function error(string $message = 'Error', $data = null, int $code = 400): JsonResponse
    {
        return response()->json([
            'status'  => 'error',
            'message' => $message,
            'data'    => $data,
        ], $code);
    }

    /**
     * Return a standardized validation error response.
     *
     * @param mixed  $errors
     * @param string $message
     * @param int    $code
     * @return \Illuminate\Http\JsonResponse
     */
    public function validationError($errors, string $message = 'Validation Error', int $code = 422): JsonResponse
    {
        return response()->json([
            'status'  => 'error',
            'message' => $message,
            'data'    => $errors,
        ], $code);
    }
}

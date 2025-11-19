<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;


/**
 * ***`JsonResponseTrait`***
 *
 * This trait provides reusable methods for creating JSON responses with different structures such as success responses,
 * error responses, and validation error responses. It abstracts away the common logic of creating JSON responses,
 * making it easier and more consistent to handle responses in your application.
 *
 *  */
trait JsonResponseTrait
{

    /**
     * Create a JSON response.
     *
     * @param  array       $data         The data to be included in the response.
     * @param  int         $status_code   The HTTP status code.
     * @param  array|null  $headers      Additional headers for the response.
     * @param  int    $option      JSON encoding option.
     * @return \Illuminate\Http\JsonResponse
     */
    public static function response(array $data, $status_code = Response::HTTP_OK, $headers = [], $option = 0): JsonResponse
    {
        return response()->json($data, $status_code, $headers, $option);
    }

    /**
     * Create a `success` JSON response.
     *
     * @param  mixed       $data              The data to be included in the response.
     * @param  int         $statusCode        The HTTP status code.
     * @param  array|null  $headers           Additional headers for the response.
     * @param  int|null    $option           JSON encoding option.
     * @return \Illuminate\Http\JsonResponse
     */
    public static function success($message = 'OK', $data = null, int $status_code = Response::HTTP_OK, $headers = [], $option = 0): JsonResponse
    {
        $responseData = [
            'success' => true,
            'message' => $message,
            'data' => $data,
            'status' => $status_code
        ];

        return static::response($responseData, $status_code, $headers, $option);
    }

    /**
     * Create an `error` JSON response.
     *
     * @param  string      $message           The error message.
     * @param  int         $status_code       The HTTP status code.
     * @param  string      $error_code        The error code
     * @param  array       $details           The error details
     * @param  array       $headers           Additional headers for the response.
     * @param  int|null    $option           JSON encoding option.
     * @return \Illuminate\Http\JsonResponse
     */
    public static function error($message = null, int $status_code = Response::HTTP_INTERNAL_SERVER_ERROR, string $error_code = 'INTERNAL_ERROR', mixed $details = "", array  $headers = [], $option = 0): JsonResponse
    {
        $responseData = [
            'success' => false,
            'message' => $message,
            'errors' => $details,
            'code' => $error_code,
            'status' => $status_code
        ];

        return static::response($responseData, $status_code, $headers, $option);
    }
}

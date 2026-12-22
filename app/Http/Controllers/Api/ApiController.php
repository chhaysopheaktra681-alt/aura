<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

abstract class ApiController extends Controller
{
    /**
     * Return a standardized success JSON response.
     */
    protected function respondWithSuccess(mixed $data = null, string $message = '', int $status = 200): JsonResponse
    {
        $payload = [
            'success' => true,
        ];

        if ($message !== '') {
            $payload['message'] = $message;
        }

        if ($data !== null) {
            $payload['data'] = $data;
        }

        return response()->json($payload, $status);
    }

    /**
     * Return a 201 Created JSON response.
     */
    protected function respondCreated(mixed $data = null, string $message = 'Resource created successfully.'): JsonResponse
    {
        return $this->respondWithSuccess($data, $message, 201);
    }

    /**
     * Return a standardized error JSON response.
     */
    protected function respondWithError(string $message, int $status = 400, mixed $errors = null): JsonResponse
    {
        $payload = [
            'success' => false,
            'message' => $message,
        ];

        if ($errors !== null) {
            $payload['errors'] = $errors;
        }

        return response()->json($payload, $status);
    }

    /**
     * Return a 404 Not Found JSON response.
     */
    protected function respondNotFound(string $message = 'Resource not found.'): JsonResponse
    {
        return $this->respondWithError($message, 404);
    }

    /**
     * Return a 401 Unauthorized JSON response.
     */
    protected function respondUnauthorized(string $message = 'Unauthenticated.'): JsonResponse
    {
        return $this->respondWithError($message, 401);
    }

    /**
     * Return a 403 Forbidden JSON response.
     */
    protected function respondForbidden(string $message = 'Forbidden.'): JsonResponse
    {
        return $this->respondWithError($message, 403);
    }
}


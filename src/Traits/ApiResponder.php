<?php

namespace Alfabet\Traits;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

trait ApiResponder
{
    /**
     * Response successfully
     *
     * @param mixed $data
     * @param string $message
     * @param [type] $statusCode
     * @return JsonResponse
     */
    protected function successResponse(
        mixed $data = null,
        string $message = "Successfully",
        int $statusCode = Response::HTTP_OK
    ): JsonResponse {
        return response()->json([
            'success' => true,
            'statusCode' => $statusCode,
            'message' => $message,
            'data' => $data,
        ], $statusCode);
    }

    /**
     * Response error
     *
     * @param mixed $data
     * @param string $message
     * @param [type] $statusCode
     * @return JsonResponse
     */
    protected function errorResponse(
        mixed $data = null,
        string $message = "Error",
        mixed $errors = null,
        int $statusCode = Response::HTTP_INTERNAL_SERVER_ERROR
    ): JsonResponse {
        return response()->json(
            [
                'success' => false,
                'statusCode' => $statusCode,
                'message' => $message,
                'data' => $data,
                'errors' => $errors,
            ],
            $statusCode
        );
    }
    /**
     * Created response successfully
     *
     * @param mixed $data
     * @param string $message
     * @return JsonResponse
     */
    protected function createdResponse(
        mixed $data = null,
        string $message = "Record created successfully",
    ): JsonResponse {
        return $this->successResponse(data: $data, message: $message, statusCode: Response::HTTP_CREATED);
    }
    /**
     * Updated response successfully
     *
     * @param mixed $data
     * @param string $message
     * @return JsonResponse
     */
    protected function updatedResponse(
        mixed $data = null,
        string $message = "Record Updated successfully",
    ): JsonResponse {
        return $this->successResponse(data: $data, message: $message, statusCode: Response::HTTP_OK);
    }
    /**
     * Deleted response successfully
     *
     * @param string $message
     * @return JsonResponse
     */
    protected function deletedResponse(
        string $message = "Record deleted successfully",
    ): JsonResponse {
        return $this->successResponse(message: $message, statusCode: Response::HTTP_OK);
    }
    /**
     * No content
     *
     * @return JsonResponse
     */
    protected function noContentResponse(): JsonResponse
    {
        return $this->errorResponse(message: "No content", statusCode: Response::HTTP_NO_CONTENT);
    }
    /**
     * Validate error response
     *
     * @param mixed $errors
     * @param string $message
     * @return JsonResponse
     */
    protected function validateErrorResponse(
        mixed $errors,
        string $message = "Validation failed",
    ): JsonResponse {
        return $this->errorResponse(message: $message, errors: $errors, statusCode: Response::HTTP_UNPROCESSABLE_ENTITY);
    }
    /**
     * Not found
     *
     * @param string $message
     * @param [type] $statusCode
     * @return JsonResponse
     */
    protected function notFoundResponse(
        string $message = 'Not found',
        int $statusCode = Response::HTTP_NOT_FOUND
    ): JsonResponse {
        return $this->errorResponse(message: $message, statusCode: $statusCode);
    }
    /**
     * Forbidden
     *
     * @param string $message
     * @param [type] $statusCode
     * @return JsonResponse
     */
    protected function forbiddenResponse(
        string $message = 'Forbidden',
        int $statusCode = Response::HTTP_FORBIDDEN
    ): JsonResponse {
        return $this->errorResponse(message: $message, statusCode: $statusCode);
    }
    /**
     * Unauthorized
     *
     * @param string $message
     * @param [type] $statusCode
     * @return JsonResponse
     */
    protected function unauthorizedResponse(
        string $message = 'Unauthorized',
        int $statusCode = Response::HTTP_UNAUTHORIZED
    ): JsonResponse {
        return $this->errorResponse(message: $message, statusCode: $statusCode);
    }
    /**
     * Bad request
     *
     * @param string $message
     * @param [type] $statusCode
     * @return JsonResponse
     */
    protected function badRequestResponse(
        string $message = 'Bad request',
        int $statusCode = Response::HTTP_BAD_REQUEST
    ): JsonResponse {
        return $this->errorResponse(message: $message, statusCode: $statusCode);
    }

    protected function paginationResponse(
        mixed $data,
        string $message = "Data retrieved successfully",
    ): JsonResponse {
        return response()->json(
            [
                'success' => true,
                'message' => $message,
                'data' => $data->items(),
                'meta' => [
                    'current_page' => $data->currentPage(),
                    'per_page' => $data->perPage(),
                    'total' => $data->total(),
                    'last_page' => $data->lastPage(),
                    'from' => $data->firstItem(),
                    'to' => $data->lastItem(),
                ],
                'links' => [
                    'first' => $data->url(1),
                    'last' => $data->url($data->lastPage()),
                    'prev' => $data->previousPageUrl(),
                    'next' => $data->nextPageUrl(),
                ],
                'error' => null,
                'status_code' => Response::HTTP_OK
            ],
            Response::HTTP_OK
        );
    }
}

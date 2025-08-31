<?php

namespace Alfabet\Actions\Concerns;

use Alfabet\Traits\ApiResponder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Lorisleiva\Actions\Concerns\AsAction as BaseAction;

trait AsAction
{
    use BaseAction;
    use ApiResponder;


    public function asController(...$args): JsonResponse
    {
        try {
            $result = $this->handle(...$args);
            return $this->handleSuccess(result: $result);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->validationErrorResponse($e->errors());
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return $this->notFoundResponse('Resource not found');
        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->unauthorizedResponse($e->getMessage());
        } catch (\Illuminate\Auth\AuthenticationException $e) {
            return $this->unauthorizedResponse('Unauthenticated');
        } catch (\Exception $e) {
            return $this->handleException($e);
        }
    }

    protected function handleSuccess(
        mixed $result
    ): JsonResponse {
        return $this->successResponse(data: $result);
    }

    protected function handleException(
        \Exception $e
    ): JsonResponse {

        if (config('app.debug')) {
            logger()->error('Action Exception: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
        }
        return $this->errorResponse(
            message: $e->getMessage(),
            errors: get_class($e),
            statusCode: $e->getCode() ?? Response::HTTP_INTERNAL_SERVER_ERROR,
        );
    }
    protected function validatorData(
        array $data,
        array $rules
    ): array {
        $validator = validator($data, $rules);
        if ($validator->fails()) {
            throw new \Illuminate\Validation\ValidationException($validator);
        }

        return $validator->validated();
    }
}

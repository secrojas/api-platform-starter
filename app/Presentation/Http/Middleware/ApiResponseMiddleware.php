<?php

declare(strict_types=1);

namespace App\Presentation\Http\Middleware;

use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiResponseMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! $response instanceof JsonResponse) {
            return $response;
        }

        $originalData = $response->getData(true);

        if (isset($originalData['success'])) {
            return $response;
        }

        $correlationId = $request->header('X-Correlation-ID');

        if ($response->isSuccessful()) {
            $formattedData = [
                'success' => true,
                'data' => $originalData,
                'meta' => [
                    'correlation_id' => $correlationId,
                    'timestamp' => now()->toIso8601String(),
                ],
            ];
        } else {
            $formattedData = [
                'success' => false,
                'error' => $this->formatError($originalData, $response->getStatusCode()),
                'correlation_id' => $correlationId,
            ];
        }

        $response->setData($formattedData);

        return $response;
    }

    private function formatError(array $data, int $statusCode): array
    {
        return [
            'code' => $this->getErrorCode($statusCode),
            'message' => $data['message'] ?? 'An error occurred',
            'details' => $data['errors'] ?? null,
        ];
    }

    private function getErrorCode(int $statusCode): string
    {
        return match ($statusCode) {
            400 => 'BAD_REQUEST',
            401 => 'UNAUTHORIZED',
            403 => 'FORBIDDEN',
            404 => 'NOT_FOUND',
            422 => 'VALIDATION_ERROR',
            429 => 'TOO_MANY_REQUESTS',
            500 => 'INTERNAL_ERROR',
            default => 'ERROR',
        };
    }
}

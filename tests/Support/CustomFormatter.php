<?php

namespace Tests\Support;

use Illuminate\Http\JsonResponse;
use Whilesmart\AgentMetrics\Interfaces\ResponseFormatterInterface;

class CustomFormatter implements ResponseFormatterInterface
{
    public function success(mixed $data = null, string $message = 'Operation successful', int $statusCode = 200): JsonResponse
    {
        return response()->json(['ok' => true, 'result' => $data], $statusCode);
    }

    public function failure(string $message = 'Operation failed', int $statusCode = 400, array $errors = []): JsonResponse
    {
        return response()->json(['ok' => false, 'error' => $message], $statusCode);
    }
}

<?php

namespace Tests\Support;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Whilesmart\AgentMetrics\Interfaces\MiddlewareHookInterface;

class RecordingHook implements MiddlewareHookInterface
{
    public function before(Request $request, string $action): ?Request
    {
        // Force a filter so the effect of the before hook is observable.
        $request->merge(['operation' => 'chat']);

        return $request;
    }

    public function after(Request $request, JsonResponse $response, string $action): JsonResponse
    {
        $response->headers->set('X-Agent-Metrics-Hook', $action);

        return $response;
    }
}

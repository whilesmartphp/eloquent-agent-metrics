<?php

namespace Whilesmart\AgentMetrics\Interfaces;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

interface MiddlewareHookInterface
{
    /**
     * Handle the request before an action runs. Return a Request to replace
     * the one used downstream, or null to leave it unchanged.
     */
    public function before(Request $request, string $action): ?Request;

    /**
     * Handle the response after an action runs. Return the response to send.
     */
    public function after(Request $request, JsonResponse $response, string $action): JsonResponse;
}

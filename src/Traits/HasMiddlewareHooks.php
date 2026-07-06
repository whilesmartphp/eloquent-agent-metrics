<?php

namespace Whilesmart\AgentMetrics\Traits;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Whilesmart\AgentMetrics\Enums\HookAction;
use Whilesmart\AgentMetrics\Interfaces\MiddlewareHookInterface;

trait HasMiddlewareHooks
{
    protected function runBeforeHooks(Request $request, HookAction|string $action): Request
    {
        $action = $action instanceof HookAction ? $action->value : $action;

        foreach ($this->resolveHooks() as $hook) {
            $result = $hook->before($request, $action);
            if ($result instanceof Request) {
                $request = $result;
            }
        }

        return $request;
    }

    protected function runAfterHooks(Request $request, JsonResponse $response, HookAction|string $action): JsonResponse
    {
        $action = $action instanceof HookAction ? $action->value : $action;

        foreach ($this->resolveHooks() as $hook) {
            $result = $hook->after($request, $response, $action);
            if ($result instanceof JsonResponse) {
                $response = $result;
            }
        }

        return $response;
    }

    /**
     * @return list<MiddlewareHookInterface>
     */
    private function resolveHooks(): array
    {
        $hooks = [];

        foreach (config('token-usage.middleware_hooks', []) as $hookClass) {
            if (! class_exists($hookClass)) {
                continue;
            }

            $hook = app($hookClass);
            if ($hook instanceof MiddlewareHookInterface) {
                $hooks[] = $hook;
            }
        }

        return $hooks;
    }
}

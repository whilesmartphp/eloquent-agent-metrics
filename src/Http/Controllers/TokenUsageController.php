<?php

namespace Whilesmart\AgentMetrics\Http\Controllers;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Whilesmart\AgentMetrics\Enums\HookAction;
use Whilesmart\AgentMetrics\Http\Resources\TokenUsageResource;
use Whilesmart\AgentMetrics\Models\TokenUsage;
use Whilesmart\AgentMetrics\Traits\ApiResponse;
use Whilesmart\AgentMetrics\Traits\HasMiddlewareHooks;
use Whilesmart\OwnerAccess\Concerns\AuthorizesOwnerController;

class TokenUsageController extends Controller
{
    use ApiResponse, AuthorizesOwnerController, HasMiddlewareHooks;

    public function index(Request $request): JsonResponse
    {
        $request = $this->runBeforeHooks($request, HookAction::INDEX);

        $query = $this->applyFilters(
            $this->scopeAccessibleOwners(TokenUsage::query(), $request->user()),
            $request,
        );

        $usages = $query->orderByDesc('created_at')
            ->paginate((int) $request->input('per_page', 25));

        $response = $this->success(
            TokenUsageResource::collection($usages)->response()->getData(true),
        );

        return $this->runAfterHooks($request, $response, HookAction::INDEX);
    }

    public function show(TokenUsage $tokenUsage, Request $request): JsonResponse
    {
        $request = $this->runBeforeHooks($request, HookAction::SHOW);

        $this->authorizeAccessTo($tokenUsage, $request->user());

        $response = $this->success(
            (new TokenUsageResource($tokenUsage))->resolve($request),
        );

        return $this->runAfterHooks($request, $response, HookAction::SHOW);
    }

    public function summary(Request $request): JsonResponse
    {
        $request = $this->runBeforeHooks($request, HookAction::SUMMARY);

        $query = $this->applyFilters(
            $this->scopeAccessibleOwners(TokenUsage::query(), $request->user()),
            $request,
        );

        $totals = [
            'prompt_tokens' => (int) (clone $query)->sum('prompt_tokens'),
            'completion_tokens' => (int) (clone $query)->sum('completion_tokens'),
            'total_tokens' => (int) (clone $query)->sum('total_tokens'),
            'cost_micro' => (int) (clone $query)->sum('cost_micro'),
            'count' => (int) (clone $query)->count(),
        ];

        $byOperation = (clone $query)
            ->selectRaw('operation, sum(total_tokens) as total_tokens, sum(cost_micro) as cost_micro, count(*) as count')
            ->groupBy('operation')
            ->get();

        $byModel = (clone $query)
            ->selectRaw('model, sum(total_tokens) as total_tokens, sum(cost_micro) as cost_micro, count(*) as count')
            ->groupBy('model')
            ->get();

        $response = $this->success([
            'currency' => config('token-usage.currency', 'USD'),
            'totals' => $totals,
            'by_operation' => $byOperation,
            'by_model' => $byModel,
        ]);

        return $this->runAfterHooks($request, $response, HookAction::SUMMARY);
    }

    private function applyFilters(Builder $query, Request $request): Builder
    {
        if ($request->filled('owner_type') && $request->filled('owner_id')) {
            $query->where('owner_type', $request->input('owner_type'))
                ->where('owner_id', $request->input('owner_id'));
        }

        if ($request->filled('operation')) {
            $query->where('operation', $request->input('operation'));
        }

        if ($request->filled('provider')) {
            $query->where('provider', $request->input('provider'));
        }

        if ($request->filled('model')) {
            $query->where('model', $request->input('model'));
        }

        if ($request->filled('since')) {
            $query->where('created_at', '>=', $request->input('since'));
        }

        if ($request->filled('until')) {
            $query->where('created_at', '<=', $request->input('until'));
        }

        return $query;
    }
}

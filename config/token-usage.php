<?php

use Whilesmart\AgentMetrics\ResponseFormatters\DefaultResponseFormatter;

return [
    'register_routes' => env('TOKEN_USAGE_REGISTER_ROUTES', true),
    'route_prefix' => env('TOKEN_USAGE_ROUTE_PREFIX', 'api'),
    'route_middleware' => ['api', 'auth:sanctum'],
    'token_usage_table' => env('TOKEN_USAGE_TABLE', 'token_usages'),
    'record_agent_runs' => true,

    // Currency the derived cost is denominated in. Cost is stored as an
    // integer number of micro-units (1e-6 of one currency unit) to avoid
    // floating-point drift.
    'currency' => env('TOKEN_USAGE_CURRENCY', 'USD'),

    // Swap the API response envelope by pointing this at your own class that
    // implements Whilesmart\AgentMetrics\Interfaces\ResponseFormatterInterface.
    'response_formatter' => DefaultResponseFormatter::class,

    // Classes implementing Whilesmart\AgentMetrics\Interfaces\MiddlewareHookInterface,
    // run before and after each read action to mutate the request or response.
    'middleware_hooks' => [
        // \App\Http\AgentMetrics\UsageHook::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Model pricing
    |--------------------------------------------------------------------------
    |
    | Per-model input/output rates used to derive cost. Each rate is the price
    | in currency micro-units per 1,000,000 tokens. Example: Gemini 2.0 Flash
    | at $0.10 per 1M input tokens is 100000 micro-USD. A model absent from
    | this map records a null cost (tokens are still counted).
    |
    */
    'pricing' => [
        'gemini-2.0-flash' => ['input' => 100_000, 'output' => 400_000],
        'gemini-2.5-flash' => ['input' => 300_000, 'output' => 2_500_000],
        'gemini-2.5-pro' => ['input' => 1_250_000, 'output' => 10_000_000],
    ],
];

<?php

namespace Whilesmart\AgentMetrics;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Whilesmart\AgentMetrics\Support\TokenMeter;

class AgentMetricsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/token-usage.php', 'token-usage');

        $this->app->singleton(TokenMeter::class);
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');

        $this->publishes([
            __DIR__.'/../config/token-usage.php' => config_path('token-usage.php'),
        ], 'token-usage-config');

        $this->publishes([
            __DIR__.'/../database/migrations' => database_path('migrations'),
        ], 'token-usage-migrations');

        if (config('token-usage.register_routes', true)) {
            Route::middleware(config('token-usage.route_middleware', ['api', 'auth:sanctum']))
                ->prefix(config('token-usage.route_prefix', 'api'))
                ->group(__DIR__.'/../routes/api.php');
        }
    }
}

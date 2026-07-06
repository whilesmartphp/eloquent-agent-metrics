<?php

namespace Whilesmart\AgentMetrics\Facades;

use Illuminate\Support\Facades\Facade;
use Whilesmart\AgentMetrics\Support\TokenMeter as TokenMeterService;

/**
 * @method static \Whilesmart\AgentMetrics\Models\TokenUsage record(\Illuminate\Database\Eloquent\Model $owner, string $provider, string $model, array $usage, string $operation = 'default', ?\Illuminate\Database\Eloquent\Model $subject = null, array $metadata = [])
 * @method static ?int cost(string $model, int $promptTokens, int $completionTokens)
 *
 * @see TokenMeterService
 */
class TokenMeter extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return TokenMeterService::class;
    }
}

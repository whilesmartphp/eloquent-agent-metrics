<?php

namespace Whilesmart\AgentMetrics\Support;

use Illuminate\Database\Eloquent\Model;
use Whilesmart\AgentMetrics\Events\TokenUsageRecorded;
use Whilesmart\AgentMetrics\Models\TokenUsage;

/**
 * The single write path into the usage ledger. Callers hand it the owner,
 * the model that ran, and the raw usage counts from the LLM response; it
 * derives the total and the cost and persists one immutable row.
 */
class TokenMeter
{
    /**
     * @param  array{prompt_tokens?: int, completion_tokens?: int, total_tokens?: int}  $usage
     */
    public function record(
        Model $owner,
        string $provider,
        string $model,
        array $usage,
        string $operation = 'default',
        ?Model $subject = null,
        array $metadata = [],
    ): TokenUsage {
        $promptTokens = (int) ($usage['prompt_tokens'] ?? 0);
        $completionTokens = (int) ($usage['completion_tokens'] ?? 0);
        $totalTokens = (int) ($usage['total_tokens'] ?? ($promptTokens + $completionTokens));

        $attributes = [
            'owner_type' => $owner->getMorphClass(),
            'owner_id' => $owner->getKey(),
            'provider' => $provider,
            'model' => $model,
            'operation' => $operation,
            'prompt_tokens' => $promptTokens,
            'completion_tokens' => $completionTokens,
            'total_tokens' => $totalTokens,
            'cost_micro' => $this->cost($model, $promptTokens, $completionTokens),
            'currency' => (string) config('token-usage.currency', 'USD'),
            'metadata' => $metadata === [] ? null : $metadata,
        ];

        if ($subject !== null) {
            $attributes['subject_type'] = $subject->getMorphClass();
            $attributes['subject_id'] = $subject->getKey();
        }

        $usage = TokenUsage::create($attributes);

        TokenUsageRecorded::dispatch($usage);

        return $usage;
    }

    /**
     * Cost in currency micro-units for the given token counts, or null when
     * the model has no configured pricing.
     */
    public function cost(string $model, int $promptTokens, int $completionTokens): ?int
    {
        $rate = config('token-usage.pricing')[$model] ?? null;

        if ($rate === null) {
            return null;
        }

        $inputRate = (int) ($rate['input'] ?? 0);
        $outputRate = (int) ($rate['output'] ?? 0);

        $micro = ($promptTokens * $inputRate + $completionTokens * $outputRate) / 1_000_000;

        return (int) round($micro);
    }
}

<?php

namespace Whilesmart\AgentMetrics\Traits;

use DateTimeInterface;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Whilesmart\AgentMetrics\Models\TokenUsage;

trait HasTokenUsage
{
    public function tokenUsages(): MorphMany
    {
        return $this->morphMany(TokenUsage::class, 'owner');
    }

    /**
     * Total tokens this owner has consumed, optionally since a given moment.
     */
    public function tokensUsed(?DateTimeInterface $since = null): int
    {
        return (int) $this->tokenUsages()
            ->when($since, fn ($q) => $q->where('created_at', '>=', $since))
            ->sum('total_tokens');
    }

    /**
     * Total cost in currency micro-units this owner has accrued, optionally
     * since a given moment.
     */
    public function tokenCost(?DateTimeInterface $since = null): int
    {
        return (int) $this->tokenUsages()
            ->when($since, fn ($q) => $q->where('created_at', '>=', $since))
            ->sum('cost_micro');
    }
}

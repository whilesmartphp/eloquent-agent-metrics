<?php

namespace Whilesmart\AgentMetrics\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Whilesmart\AgentMetrics\Models\TokenUsage;

/**
 * Fired after a usage row is written. Hosts can listen to enforce quotas,
 * push to their own analytics, or react however they need without touching
 * the package.
 */
class TokenUsageRecorded
{
    use Dispatchable, SerializesModels;

    public function __construct(public TokenUsage $tokenUsage) {}
}

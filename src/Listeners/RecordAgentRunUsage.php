<?php

namespace Whilesmart\AgentMetrics\Listeners;

use Illuminate\Database\Eloquent\Model;
use Whilesmart\AgentMetrics\Support\TokenMeter;
use Whilesmart\Agents\Events\AgentRunCompleted;

final class RecordAgentRunUsage
{
    public function __construct(private TokenMeter $meter) {}

    public function handle(AgentRunCompleted $event): void
    {
        $owner = $event->request->context->user;
        $usage = $event->result->usage;
        $tokens = (int) ($usage['prompt_tokens'] ?? 0)
            + (int) ($usage['completion_tokens'] ?? 0);

        if (! $owner instanceof Model || $tokens <= 0) {
            return;
        }

        $this->meter->record(
            owner: $owner,
            provider: (string) ($event->request->provider ?? 'unknown'),
            model: (string) ($event->request->model ?? 'unknown'),
            usage: $usage,
            operation: 'agent.'.$event->harness,
            metadata: [
                'harness' => $event->harness,
                'steps' => $event->result->steps,
                'finish_reason' => $event->result->finishReason,
            ],
        );
    }
}

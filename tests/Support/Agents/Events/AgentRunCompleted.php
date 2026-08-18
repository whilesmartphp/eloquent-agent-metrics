<?php

namespace Whilesmart\Agents\Events;

final readonly class AgentRunCompleted
{
    public function __construct(
        public string $harness,
        public object $request,
        public object $result,
    ) {}
}

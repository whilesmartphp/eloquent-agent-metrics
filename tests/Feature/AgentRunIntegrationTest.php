<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Event;
use PHPUnit\Framework\Attributes\Test;
use Tests\Support\Owner;
use Tests\TestCase;
use Whilesmart\Agents\Events\AgentRunCompleted;

class AgentRunIntegrationTest extends TestCase
{
    #[Test]
    public function completed_agent_runs_are_recorded_for_eloquent_owners(): void
    {
        $owner = new Owner;
        $owner->id = 7;

        $context = new class($owner)
        {
            public function __construct(public Owner $user) {}
        };
        $request = (object) [
            'context' => $context,
            'provider' => 'gemini',
            'model' => 'gemini-2.5-flash',
        ];
        $result = (object) [
            'usage' => ['prompt_tokens' => 40, 'completion_tokens' => 10],
            'steps' => 2,
            'finishReason' => 'stop',
        ];

        Event::dispatch(new AgentRunCompleted('assistant', $request, $result));

        $this->assertDatabaseHas('token_usages', [
            'owner_type' => $owner->getMorphClass(),
            'owner_id' => 7,
            'provider' => 'gemini',
            'model' => 'gemini-2.5-flash',
            'operation' => 'agent.assistant',
            'prompt_tokens' => 40,
            'completion_tokens' => 10,
            'total_tokens' => 50,
        ]);
    }
}

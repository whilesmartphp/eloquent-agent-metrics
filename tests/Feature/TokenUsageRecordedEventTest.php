<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Event;
use PHPUnit\Framework\Attributes\Test;
use Tests\Support\Owner;
use Tests\TestCase;
use Whilesmart\AgentMetrics\Events\TokenUsageRecorded;
use Whilesmart\AgentMetrics\Support\TokenMeter;

class TokenUsageRecordedEventTest extends TestCase
{
    #[Test]
    public function recording_usage_dispatches_an_event(): void
    {
        Event::fake([TokenUsageRecorded::class]);

        $owner = new Owner;
        $owner->id = 1;

        app(TokenMeter::class)->record(
            $owner,
            'gemini',
            'gemini-2.0-flash',
            ['prompt_tokens' => 100, 'completion_tokens' => 50],
            'chat',
        );

        Event::assertDispatched(
            TokenUsageRecorded::class,
            fn (TokenUsageRecorded $event) => $event->tokenUsage->total_tokens === 150
                && $event->tokenUsage->operation === 'chat',
        );
    }
}

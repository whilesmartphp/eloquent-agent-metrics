<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\Test;
use Tests\Support\CustomFormatter;
use Tests\TestCase;
use Whilesmart\AgentMetrics\Models\TokenUsage;

class ResponseFormatterTest extends TestCase
{
    private const OWNER = 'App\\Models\\Workspace';

    #[Test]
    public function it_uses_the_default_envelope(): void
    {
        $this->getJson('/api/token-usage')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', 'Operation successful')
            ->assertJsonPath('data.meta.total', 0);
    }

    #[Test]
    public function it_honors_a_swapped_response_formatter(): void
    {
        config(['token-usage.response_formatter' => CustomFormatter::class]);

        TokenUsage::create(['owner_type' => self::OWNER, 'owner_id' => 1, 'provider' => 'gemini', 'model' => 'gemini-2.0-flash', 'operation' => 'chat', 'total_tokens' => 100]);

        $this->getJson('/api/token-usage')
            ->assertOk()
            ->assertJsonPath('ok', true)
            ->assertJsonPath('result.meta.total', 1)
            ->assertJsonMissingPath('success');
    }
}

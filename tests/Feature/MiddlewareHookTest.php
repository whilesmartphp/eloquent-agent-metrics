<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\Test;
use Tests\Support\RecordingHook;
use Tests\TestCase;
use Whilesmart\AgentMetrics\Models\TokenUsage;

class MiddlewareHookTest extends TestCase
{
    private const OWNER = 'App\\Models\\Workspace';

    protected function setUp(): void
    {
        parent::setUp();

        config(['token-usage.middleware_hooks' => [RecordingHook::class]]);
    }

    #[Test]
    public function the_before_hook_can_rewrite_the_request(): void
    {
        TokenUsage::create(['owner_type' => self::OWNER, 'owner_id' => 1, 'provider' => 'gemini', 'model' => 'gemini-2.0-flash', 'operation' => 'chat', 'total_tokens' => 100]);
        TokenUsage::create(['owner_type' => self::OWNER, 'owner_id' => 1, 'provider' => 'gemini', 'model' => 'gemini-2.0-flash', 'operation' => 'report.narrative', 'total_tokens' => 100]);

        // No operation filter is sent, but the before hook forces operation=chat.
        $this->getJson('/api/token-usage?owner_type='.urlencode(self::OWNER).'&owner_id=1')
            ->assertOk()
            ->assertJsonCount(1, 'data.data')
            ->assertJsonPath('data.data.0.operation', 'chat');
    }

    #[Test]
    public function the_after_hook_can_decorate_the_response(): void
    {
        $this->getJson('/api/token-usage')
            ->assertOk()
            ->assertHeader('X-Agent-Metrics-Hook', 'index');
    }
}

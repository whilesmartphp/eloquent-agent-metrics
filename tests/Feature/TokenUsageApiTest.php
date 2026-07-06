<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\Test;
use Tests\Support\Owner;
use Tests\TestCase;
use Whilesmart\AgentMetrics\Models\TokenUsage;
use Whilesmart\AgentMetrics\Support\TokenMeter;

class TokenUsageApiTest extends TestCase
{
    private const OWNER = 'App\\Models\\Workspace';

    #[Test]
    public function the_meter_records_a_row_and_derives_total_and_cost(): void
    {
        $owner = new Owner;
        $owner->id = 1;

        $subject = new Owner;
        $subject->id = 99;

        app(TokenMeter::class)->record(
            $owner,
            'gemini',
            'gemini-2.0-flash',
            ['prompt_tokens' => 1000, 'completion_tokens' => 500],
            'chat',
            $subject,
            ['harness' => 'assistant'],
        );

        // 1000 * 0.10 + 500 * 0.40 (per 1M) = 100 + 200 = 300 micro-USD.
        $this->assertDatabaseHas('token_usages', [
            'owner_type' => Owner::class,
            'owner_id' => 1,
            'subject_type' => Owner::class,
            'subject_id' => 99,
            'operation' => 'chat',
            'prompt_tokens' => 1000,
            'completion_tokens' => 500,
            'total_tokens' => 1500,
            'cost_micro' => 300,
        ]);
    }

    #[Test]
    public function it_lists_usage_scoped_to_an_owner(): void
    {
        TokenUsage::create(['owner_type' => self::OWNER, 'owner_id' => 1, 'provider' => 'gemini', 'model' => 'gemini-2.0-flash', 'operation' => 'chat', 'total_tokens' => 100]);
        TokenUsage::create(['owner_type' => self::OWNER, 'owner_id' => 2, 'provider' => 'gemini', 'model' => 'gemini-2.0-flash', 'operation' => 'chat', 'total_tokens' => 100]);

        $this->getJson('/api/token-usage?owner_type='.urlencode(self::OWNER).'&owner_id=1')
            ->assertOk()
            ->assertJsonCount(1, 'data.data')
            ->assertJsonPath('data.data.0.owner_id', 1);
    }

    #[Test]
    public function it_summarizes_usage_by_operation_and_model(): void
    {
        TokenUsage::create(['owner_type' => self::OWNER, 'owner_id' => 1, 'provider' => 'gemini', 'model' => 'gemini-2.0-flash', 'operation' => 'chat', 'total_tokens' => 100, 'cost_micro' => 10]);
        TokenUsage::create(['owner_type' => self::OWNER, 'owner_id' => 1, 'provider' => 'gemini', 'model' => 'gemini-2.0-flash', 'operation' => 'chat', 'total_tokens' => 100, 'cost_micro' => 10]);
        TokenUsage::create(['owner_type' => self::OWNER, 'owner_id' => 1, 'provider' => 'gemini', 'model' => 'gemini-2.5-pro', 'operation' => 'report.narrative', 'total_tokens' => 200, 'cost_micro' => 40]);

        $this->getJson('/api/token-usage/summary')
            ->assertOk()
            ->assertJsonPath('data.totals.total_tokens', 400)
            ->assertJsonPath('data.totals.cost_micro', 60)
            ->assertJsonPath('data.totals.count', 3)
            ->assertJsonCount(2, 'data.by_operation')
            ->assertJsonCount(2, 'data.by_model');
    }

    #[Test]
    public function it_shows_a_single_usage_row(): void
    {
        $usage = TokenUsage::create(['owner_type' => self::OWNER, 'owner_id' => 1, 'provider' => 'gemini', 'model' => 'gemini-2.0-flash', 'operation' => 'chat', 'total_tokens' => 100]);

        $this->getJson("/api/token-usage/{$usage->id}")
            ->assertOk()
            ->assertJsonPath('data.id', $usage->id)
            ->assertJsonPath('data.operation', 'chat');
    }
}

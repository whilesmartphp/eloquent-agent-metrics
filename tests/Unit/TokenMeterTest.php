<?php

namespace Tests\Unit;

use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;
use Whilesmart\AgentMetrics\Support\TokenMeter;

class TokenMeterTest extends TestCase
{
    #[Test]
    public function it_derives_cost_from_the_configured_pricing(): void
    {
        $meter = app(TokenMeter::class);

        // 2000 * 0.10 + 1000 * 0.40 (per 1M micro-USD) = 200 + 400 = 600.
        $this->assertSame(600, $meter->cost('gemini-2.0-flash', 2000, 1000));
    }

    #[Test]
    public function it_returns_null_cost_for_an_unpriced_model(): void
    {
        $meter = app(TokenMeter::class);

        $this->assertNull($meter->cost('some-unlisted-model', 1000, 1000));
    }

    #[Test]
    public function it_falls_back_to_the_sum_when_total_tokens_is_absent(): void
    {
        $meter = app(TokenMeter::class);

        $usage = $meter->cost('gemini-2.5-pro', 1_000_000, 0);

        // 1M input at 1_250_000 micro-USD per 1M = 1_250_000.
        $this->assertSame(1_250_000, $usage);
    }
}

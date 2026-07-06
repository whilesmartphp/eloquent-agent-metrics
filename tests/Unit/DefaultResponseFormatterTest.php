<?php

namespace Tests\Unit;

use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;
use Whilesmart\AgentMetrics\ResponseFormatters\DefaultResponseFormatter;

class DefaultResponseFormatterTest extends TestCase
{
    #[Test]
    public function it_formats_a_success_envelope(): void
    {
        $response = (new DefaultResponseFormatter)->success(['a' => 1], 'done', 201);

        $this->assertSame(201, $response->status());
        $this->assertSame(['success' => true, 'message' => 'done', 'data' => ['a' => 1]], $response->getData(true));
    }

    #[Test]
    public function it_formats_a_failure_envelope(): void
    {
        $response = (new DefaultResponseFormatter)->failure('nope', 422, ['field' => 'bad']);

        $this->assertSame(422, $response->status());
        $this->assertSame(['success' => false, 'message' => 'nope', 'errors' => ['field' => 'bad']], $response->getData(true));
    }
}

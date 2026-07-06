<?php

namespace Tests\Feature;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Builder;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;
use Whilesmart\AgentMetrics\Models\TokenUsage;
use Whilesmart\OwnerAccess\Contracts\OwnerAuthorizer;

class TokenUsageAuthorizationTest extends TestCase
{
    private const OWNER = 'App\\Models\\Workspace';

    protected function setUp(): void
    {
        parent::setUp();

        $this->app->instance(OwnerAuthorizer::class, new class implements OwnerAuthorizer
        {
            public function authorize(?Authenticatable $user, string $ownerType, mixed $ownerId): bool
            {
                return false;
            }

            public function scope(Builder $query, ?Authenticatable $user, string $ownerTypeColumn = 'owner_type', string $ownerIdColumn = 'owner_id'): Builder
            {
                return $query->whereRaw('0 = 1');
            }
        });
    }

    #[Test]
    public function show_is_forbidden_when_authorizer_denies(): void
    {
        $usage = TokenUsage::create(['owner_type' => self::OWNER, 'owner_id' => 1, 'provider' => 'gemini', 'model' => 'gemini-2.0-flash', 'operation' => 'chat', 'total_tokens' => 100]);

        $this->getJson("/api/token-usage/{$usage->id}")->assertForbidden();
    }

    #[Test]
    public function index_and_summary_return_nothing_when_scope_denies(): void
    {
        TokenUsage::create(['owner_type' => self::OWNER, 'owner_id' => 1, 'provider' => 'gemini', 'model' => 'gemini-2.0-flash', 'operation' => 'chat', 'total_tokens' => 100, 'cost_micro' => 10]);

        $this->getJson('/api/token-usage')
            ->assertOk()
            ->assertJsonPath('data.meta.total', 0);

        $this->getJson('/api/token-usage/summary')
            ->assertOk()
            ->assertJsonPath('data.totals.count', 0)
            ->assertJsonPath('data.totals.total_tokens', 0);
    }
}

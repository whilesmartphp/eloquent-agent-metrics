<?php

namespace Whilesmart\AgentMetrics\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Whilesmart\AgentMetrics\Database\Factories\TokenUsageFactory;

class TokenUsage extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = ['id'];

    protected $casts = [
        'prompt_tokens' => 'integer',
        'completion_tokens' => 'integer',
        'total_tokens' => 'integer',
        'cost_micro' => 'integer',
        'metadata' => 'array',
    ];

    public function getTable(): string
    {
        return config('token-usage.token_usage_table', 'token_usages');
    }

    /**
     * The entity the usage is attributed to (the one that gets billed):
     * a user, workspace, organization, and so on.
     */
    public function owner(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * What produced the usage (a chat message, a generated report, an
     * enriched activity). Optional context, not every row has one.
     */
    public function subject(): MorphTo
    {
        return $this->morphTo();
    }

    protected static function newFactory(): TokenUsageFactory
    {
        return TokenUsageFactory::new();
    }
}

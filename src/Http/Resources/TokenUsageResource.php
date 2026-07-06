<?php

namespace Whilesmart\AgentMetrics\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TokenUsageResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'owner_type' => $this->owner_type,
            'owner_id' => $this->owner_id,
            'subject_type' => $this->subject_type,
            'subject_id' => $this->subject_id,
            'provider' => $this->provider,
            'model' => $this->model,
            'operation' => $this->operation,
            'prompt_tokens' => (int) $this->prompt_tokens,
            'completion_tokens' => (int) $this->completion_tokens,
            'total_tokens' => (int) $this->total_tokens,
            'cost_micro' => $this->cost_micro === null ? null : (int) $this->cost_micro,
            'currency' => $this->currency,
            'metadata' => $this->metadata,
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}

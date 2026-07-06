<?php

namespace Whilesmart\AgentMetrics\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Whilesmart\AgentMetrics\Models\TokenUsage;

class TokenUsageFactory extends Factory
{
    protected $model = TokenUsage::class;

    public function definition(): array
    {
        $prompt = $this->faker->numberBetween(100, 5000);
        $completion = $this->faker->numberBetween(50, 3000);

        return [
            'provider' => 'gemini',
            'model' => 'gemini-2.0-flash',
            'operation' => $this->faker->randomElement(['chat', 'report.narrative', 'activity.enrich']),
            'prompt_tokens' => $prompt,
            'completion_tokens' => $completion,
            'total_tokens' => $prompt + $completion,
            'cost_micro' => (int) round(($prompt * 100_000 + $completion * 400_000) / 1_000_000),
            'currency' => 'USD',
        ];
    }
}

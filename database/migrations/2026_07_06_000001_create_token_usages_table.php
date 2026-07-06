<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(config('token-usage.token_usage_table', 'token_usages'), function (Blueprint $table) {
            $table->id();
            $table->morphs('owner');
            $table->nullableMorphs('subject');

            $table->string('provider');
            $table->string('model');
            $table->string('operation')->default('default');

            $table->unsignedBigInteger('prompt_tokens')->default(0);
            $table->unsignedBigInteger('completion_tokens')->default(0);
            $table->unsignedBigInteger('total_tokens')->default(0);

            $table->bigInteger('cost_micro')->nullable();
            $table->string('currency', 3)->default('USD');

            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['owner_type', 'owner_id', 'created_at']);
            $table->index(['owner_type', 'owner_id', 'operation']);
            $table->index(['owner_type', 'owner_id', 'model']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(config('token-usage.token_usage_table', 'token_usages'));
    }
};

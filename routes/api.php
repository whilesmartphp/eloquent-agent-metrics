<?php

use Illuminate\Support\Facades\Route;
use Whilesmart\AgentMetrics\Http\Controllers\TokenUsageController;

// Summary must precede the wildcard so it is not bound as a record id.
Route::get('token-usage/summary', [TokenUsageController::class, 'summary']);
Route::get('token-usage', [TokenUsageController::class, 'index']);
Route::get('token-usage/{tokenUsage}', [TokenUsageController::class, 'show']);

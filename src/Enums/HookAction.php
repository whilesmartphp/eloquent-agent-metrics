<?php

namespace Whilesmart\AgentMetrics\Enums;

enum HookAction: string
{
    case INDEX = 'index';
    case SHOW = 'show';
    case SUMMARY = 'summary';

    /**
     * Get all predefined hook actions.
     */
    public static function all(): array
    {
        return array_column(self::cases(), 'value');
    }
}

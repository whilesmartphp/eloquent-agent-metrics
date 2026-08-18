# Changelog

## [1.1.0] - 2026-08-18

- Completed runs from `whilesmart/eloquent-agents` are recorded automatically when the package is installed, while provider-neutral manual recording remains available for other model calls.

## [1.0.0] - 2026-07-06

- Polymorphic, cost-aware token-usage ledger with an owner and an optional subject.
- `TokenMeter` write path that derives total tokens and cost from configurable per-model pricing.
- `HasTokenUsage` owner trait with usage and cost helpers.
- Owner-scoped read API: ledger index, single row, and an aggregated summary.
- Swappable response formatter, before/after middleware hooks, and a `TokenUsageRecorded` event for host customization.

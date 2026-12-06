# Changelog

All notable changes to `filament-clusters` will be documented in this file.

## Unreleased (2.0.0)

### Breaking
- Require Filament ^4.0, PHP ^8.2 and Laravel 11.28 / 12 / 13. Filament 3 support is dropped.
- `Cluster` now extends `Filament\Schemas\Components\FusedGroup` and renders with Filament's native fused-group markup. The package no longer ships CSS or views.
- Removed `Cluster::getResponsiveClasses()`, `getName()`, the `CanBeValidated` helpers and `Guava\FilamentClusters\Forms\Concerns\HasExtraFieldWrapperAttributes` (now provided by Filament).

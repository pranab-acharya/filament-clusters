<?php

namespace Guava\FilamentClusters\Forms;

use Closure;
use Filament\Forms\Components\Concerns\CanBeAutofocused;
use Filament\Schemas\Components\FusedGroup;

/**
 * Visually clusters multiple fields into one.
 *
 * Since Filament 4 ships a native `FusedGroup` for this, the Cluster is a thin layer on top of it that
 * keeps the v1 API (`make()` distributing the columns by child count, `required()`, `hint*()`).
 */
class Cluster extends FusedGroup
{
    use CanBeAutofocused;
    use Concerns\HasHint;

    protected function setUp(): void
    {
        parent::setUp();

        $this->setUpHint();
    }

    /**
     * By default the children are distributed horizontally (one column per child), like in v1.
     * Call `columns(1)` for a vertical cluster, or pass a breakpoint array.
     *
     * @param  array<mixed> | Closure  $schema
     */
    public static function make(array | Closure $schema = []): static
    {
        $static = app(static::class, ['schema' => $schema]);

        if (is_array($schema) && count($schema) > 0) {
            $static->columns(count($schema));
        }

        $static->configure();

        return $static;
    }

    /**
     * Marks the cluster label as required. When never called, the cluster is considered required if any
     * of its child fields is required.
     */
    public function required(bool | Closure $condition = true): static
    {
        return $this->markAsRequired($condition);
    }
}

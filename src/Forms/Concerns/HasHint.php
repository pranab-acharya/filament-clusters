<?php

namespace Guava\FilamentClusters\Forms\Concerns;

use BackedEnum;
use Closure;
use Filament\Actions\Action;
use Filament\Schemas\Components\FusedGroup;
use Filament\Schemas\Components\Icon;
use Filament\Schemas\Components\Text;
use Illuminate\Contracts\Support\Htmlable;

/**
 * Hint API (hint, hintColor, hintIcon, hintAction(s)) for a `FusedGroup`.
 *
 * Filament's own `HasHint` trait is typed to `Field | Placeholder`, which a `FusedGroup`
 * (the base of the Cluster) is not, so the same behaviour is provided here, rendered into
 * the `afterLabel` slot exactly like Filament does for fields.
 */
trait HasHint
{
    protected string | Htmlable | Closure | null $hint = null;

    /**
     * @var array<Action | Closure>
     */
    protected array $hintActions = [];

    /**
     * @var string | array<string> | Closure | null
     */
    protected string | array | Closure | null $hintColor = null;

    protected string | BackedEnum | Htmlable | Closure | null $hintIcon = null;

    protected string | Closure | null $hintIconTooltip = null;

    protected function setUpHint(): void
    {
        $this->afterLabel(function (FusedGroup $component): array {
            /** @var self $component */
            $components = [];

            if ($component->hasHint()) {
                $components[] = Text::make(static function (Text $text): string | Htmlable | null {
                    /** @var self $parentComponent */
                    $parentComponent = $text->getContainer()->getParentComponent();

                    return $parentComponent->getHint();
                })
                    ->color(static function (Text $text): string | array | null {
                        /** @var self $parentComponent */
                        $parentComponent = $text->getContainer()->getParentComponent();

                        return $parentComponent->getHintColor();
                    })
                    ->visible(static function (Text $text): bool {
                        /** @var self $parentComponent */
                        $parentComponent = $text->getContainer()->getParentComponent();

                        return filled($parentComponent->getHint());
                    });
            }

            if ($component->hasHintIcon()) {
                $components[] = Icon::make(static function (Icon $icon): string | BackedEnum | Htmlable | null {
                    /** @var self $parentComponent */
                    $parentComponent = $icon->getContainer()->getParentComponent();

                    return $parentComponent->getHintIcon();
                })
                    ->tooltip(static function (Icon $icon): ?string {
                        /** @var self $parentComponent */
                        $parentComponent = $icon->getContainer()->getParentComponent();

                        return $parentComponent->getHintIconTooltip();
                    })
                    ->visible(static function (Icon $icon): bool {
                        /** @var self $parentComponent */
                        $parentComponent = $icon->getContainer()->getParentComponent();

                        return filled($parentComponent->getHintIcon());
                    })
                    ->color(static function (Icon $icon): string | array | null {
                        /** @var self $parentComponent */
                        $parentComponent = $icon->getContainer()->getParentComponent();

                        return $parentComponent->getHintColor();
                    });
            }

            return [
                ...$components,
                ...$component->getHintActions(),
            ];
        });
    }

    public function hint(string | Htmlable | Closure | null $hint): static
    {
        $this->hint = $hint;

        return $this;
    }

    /**
     * @param  string | array<string> | Closure | null  $color
     */
    public function hintColor(string | array | Closure | null $color): static
    {
        $this->hintColor = $color;

        return $this;
    }

    public function hintIcon(string | BackedEnum | Htmlable | Closure | null $icon, string | Closure | null $tooltip = null): static
    {
        $this->hintIcon = $icon;

        if (func_num_args() >= 2) {
            $this->hintIconTooltip($tooltip);
        }

        return $this;
    }

    public function hintIconTooltip(string | Closure | null $tooltip): static
    {
        $this->hintIconTooltip = $tooltip;

        return $this;
    }

    public function hintAction(Action | Closure $action): static
    {
        $this->hintActions([$action]);

        return $this;
    }

    /**
     * @param  array<Action | Closure>  $actions
     */
    public function hintActions(array $actions): static
    {
        $this->hintActions = [
            ...$this->hintActions,
            ...$actions,
        ];

        return $this;
    }

    public function hasHint(): bool
    {
        return filled($this->hint);
    }

    public function getHint(): string | Htmlable | null
    {
        return $this->evaluate($this->hint);
    }

    /**
     * @return string | array<string> | null
     */
    public function getHintColor(): string | array | null
    {
        return $this->evaluate($this->hintColor);
    }

    public function hasHintIcon(): bool
    {
        return filled($this->hintIcon);
    }

    public function getHintIcon(): string | BackedEnum | Htmlable | null
    {
        return $this->evaluate($this->hintIcon);
    }

    public function getHintIconTooltip(): ?string
    {
        return $this->evaluate($this->hintIconTooltip);
    }

    /**
     * @return array<Action>
     */
    public function getHintActions(): array
    {
        return array_filter(array_map(
            fn (Action | Closure $hintAction): ?Action => $this->evaluate($hintAction),
            $this->hintActions,
        ));
    }
}

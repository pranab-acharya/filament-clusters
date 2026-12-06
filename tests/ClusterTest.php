<?php

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\FusedGroup;
use Guava\FilamentClusters\Forms\Cluster;
use Guava\FilamentClusters\Tests\Fixtures\ClusterForm;
use Livewire\Livewire;

it('is a Filament fused group', function (): void {
    expect(Cluster::make())->toBeInstanceOf(FusedGroup::class);
});

it('distributes the columns by the number of children, like v1', function (): void {
    $cluster = Cluster::make([
        TextInput::make('a'),
        TextInput::make('b'),
        TextInput::make('c'),
    ]);

    expect($cluster->getColumns('lg'))->toBe(3);
});

it('lets the columns be customised', function (): void {
    $cluster = Cluster::make([
        TextInput::make('a'),
        TextInput::make('b'),
    ])->columns(1);

    expect($cluster->getColumns('lg'))->toBe(1);
});

it('is required when a child field is required', function (): void {
    expect(Cluster::make([TextInput::make('a')->required(), TextInput::make('b')])->isMarkedAsRequired())->toBeTrue()
        ->and(Cluster::make([TextInput::make('a'), TextInput::make('b')])->isMarkedAsRequired())->toBeFalse();
});

it('can override the required state', function (): void {
    expect(Cluster::make([TextInput::make('a')])->required()->isMarkedAsRequired())->toBeTrue()
        ->and(Cluster::make([TextInput::make('a')->required()])->required(false)->isMarkedAsRequired())->toBeFalse()
        ->and(Cluster::make([TextInput::make('a')])->required(fn (): bool => true)->isMarkedAsRequired())->toBeTrue();
});

it('supports the hint api', function (): void {
    $cluster = Cluster::make()
        ->hint('Per Annum')
        ->hintColor('danger')
        ->hintIcon('heroicon-m-question-mark-circle', 'Tooltip');

    expect($cluster->hasHint())->toBeTrue()
        ->and($cluster->getHint())->toBe('Per Annum')
        ->and($cluster->getHintColor())->toBe('danger')
        ->and($cluster->hasHintIcon())->toBeTrue()
        ->and($cluster->getHintIconTooltip())->toBe('Tooltip');
});

it('renders the children, label and hint', function (): void {
    Livewire::test(ClusterForm::class)
        ->assertSuccessful()
        ->assertSee('CTC Range')
        ->assertSee('Per Annum')
        ->assertSeeHtml('fi-sc-fused-group')
        ->assertSeeHtml('data.minimum_salary')
        ->assertSeeHtml('data.maximum_salary');
});

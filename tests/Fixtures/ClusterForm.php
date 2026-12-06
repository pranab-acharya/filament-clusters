<?php

namespace Guava\FilamentClusters\Tests\Fixtures;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Guava\FilamentClusters\Forms\Cluster;
use Livewire\Component;

class ClusterForm extends Component implements HasSchemas
{
    use InteractsWithSchemas;

    public ?array $data = [];

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Cluster::make([
                    TextInput::make('minimum_salary')->required(),
                    TextInput::make('maximum_salary'),
                ])
                    ->label('CTC Range')
                    ->hint('Per Annum'),
            ]);
    }

    public function render(): string
    {
        return '<div>{{ $this->form }}</div>';
    }
}

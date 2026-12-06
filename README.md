![Filament Cluster Banner](docs/images/banner.jpg)

# Filament Clusters

[![Latest Version on Packagist](https://img.shields.io/packagist/v/guava/filament-clusters.svg?style=flat-square)](https://packagist.org/packages/guava/filament-clusters)
[![GitHub Tests Action Status](https://img.shields.io/github/actions/workflow/status/guava/filament-clusters/run-tests.yml?branch=main&label=tests&style=flat-square)](https://github.com/guava/filament-clusters/actions?query=workflow%3Arun-tests+branch%3Amain)
[![GitHub Code Style Action Status](https://img.shields.io/github/actions/workflow/status/guava/filament-clusters/fix-php-code-style-issues.yml?branch=main&label=code%20style&style=flat-square)](https://github.com/guava/filament-clusters/actions?query=workflow%3A"Fix+PHP+code+style+issues"+branch%3Amain)
[![Total Downloads](https://img.shields.io/packagist/dt/guava/filament-clusters.svg?style=flat-square)](https://packagist.org/packages/guava/filament-clusters)

Filament Clusters allows you to visually cluster multiple fields together. 

On Filament 4 the Cluster is a thin layer on top of Filament's native `FusedGroup` component (it keeps the v1 API, e.g. distributing the columns by the number of children). Functionality wise it is similar to the `Group` component except that the fields look visually as one, which is useful for tighly coupled form fields, such as a currency and amount which only make sense together.

## Showcase

![Screenshot 01](docs/images/screenshot_01.jpg)

![Screenshot 02](docs/images/screenshot_02.png)

## Support us

Your support is key to the continual advancement of our plugin. We appreciate every user who has contributed to our journey so far.

While our plugin is available for all to use, if you are utilizing it for commercial purposes and believe it adds significant value to your business, we kindly ask you to consider supporting us through GitHub Sponsors. This sponsorship will assist us in continuous development and maintenance to keep our plugin robust and up-to-date. Any amount you contribute will greatly help towards reaching our goals. Join us in making this plugin even better and driving further innovation.

## Compatibility

| Package version | Filament | Laravel          | PHP      |
|-----------------|----------|------------------|----------|
| 2.x (this line) | 4.x      | 11.28, 12, 13    | 8.2+     |
| 1.x             | 3.x      | 10, 11, 12       | 8.1+     |

Laravel 13 requires PHP 8.3 or higher.

## Installation

You can install the package via composer:

```bash
composer require guava/filament-clusters
```

### Upgrading from 1.x (Filament 3)

- Filament 3 is no longer supported. Upgrade your application to Filament 4 first.
- Filament 4 ships a native `Filament\Schemas\Components\FusedGroup`. The `Cluster` now extends it, so it renders with Filament's own fused-group styling and no longer registers any CSS of its own (the `guava-fi-cl-cluster` classes and the `filament-clusters::*` views are gone). If you published or overrode those views or targeted those CSS classes, switch to `Filament\Schemas\Components\FusedGroup`'s `fi-sc-fused-group` markup.
- `Cluster::make([...])`, `label()`, `hint()` (and `hintColor()`, `hintIcon()`, `hintAction()`), `helperText()`, `required()`, `columns()`, `columnSpan()` and `extraFieldWrapperAttributes()` keep working.
- Removed from `Cluster`: `getResponsiveClasses()`, the `name` / `getName()` accessors and the field validation helpers (`rules()`, `nullable()`, ...). They only ever applied to the cluster wrapper, not to the fields inside it.
- Use `Filament\Schemas\Components\Utilities\Get` / `Set` (instead of `Filament\Forms\Get` / `Set`) in closures, and `Filament\Schemas\Components\*` for layout components, as in any Filament 4 app.

## Usage

It's simple as:
```php
use Guava\FilamentClusters\Forms\Cluster;

Cluster::make([
    // Your schema
]);
```

For example for a currency and amount cluster: 
```php
use Guava\FilamentClusters\Forms\Cluster;

Cluster::make([
    \Filament\Forms\Components\Select::make('currency')
        ->options(['EUR', 'USD']),
    
    \Filament\Forms\Components\TextInput::make('amount')
        ->numeric()
        ->required(),
]),
```

#### Customization
You can add a label, hint, helper text or actions to your Cluster:
```php
use Guava\FilamentClusters\Forms\Cluster;

Cluster::make([
    // Schema
])
    ->label('My label')
    ->hint('Useful hint')
    ->helperText('Help when you\'re stuck');
```

#### Grid
By default, the cluster automatically distributes the space among each child component. You can however customize it using `columns` and `columnSpan` for each child, just like you're used to from Filament:

```php
use Guava\FilamentClusters\Forms\Cluster;

Cluster::make([
    // Schema
])->columns(5);
```

#### Vertical Clusters
To create a vertical clusters, you simply need set the columns of the Cluster to 1:

```php
Cluster::make([
    // Schema
])->columns(1);
```

#### Different Breakpoints
The breakpoints use the same system as Filament`s columns, so you can customize each breakpoint by passing in an array:

```php
Cluster::make([
    // Schema
])->columns([
    'default' => 1,
    'lg' => 3,
]);
```

## Contributing

Please see [CONTRIBUTING](./.github/CONTRIBUTING.md) for details.

## Security Vulnerabilities

Please review [our security policy](../../security/policy) on how to report security vulnerabilities.

## Credits

- [Lukas Frey](https://github.com/GuavaCZ)
- [All Contributors](../../contributors)

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.

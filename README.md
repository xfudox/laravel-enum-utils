# Laravel Enum Utils

Utilities that add features to standard PHP enums, to make them more useful and usable in Laravel projects.

## About

PHP enums are a good base for typed sets of values. This package adds small, focused tools on top of them. Each tool is a trait or attribute that you add to your own enum, so you keep full control of your enum classes.

## Features

Features are added as the related issues are implemented. See the [issue tracker](https://gitlab.com/laravel-utils1/enum-utils/-/issues) for the current status and the roadmap.

## Requirements

- PHP 8.2 or later
- Laravel 11.x, 12.x, or 13.x

## Installation

```bash
composer require xfudox/laravel-enum-utils
```

> The package is not on Packagist yet. This section will be completed when the first release is published.

The package service provider (`Xfudox\LaravelEnumUtils\LaravelEnumUtilsServiceProvider`) is registered automatically through Laravel package discovery.

## Usage

Add the package trait or attribute to your own enum:

```php
use Xfudox\LaravelEnumUtils\...;

enum Status: string
{
    // Add the package trait or attribute here.
}
```

### Arrayable

Add the `Arrayable` trait to list the enum cases as arrays. It works with string-backed, int-backed, and pure enums.

```php
use Xfudox\LaravelEnumUtils\Concerns\Arrayable;

enum Status: string
{
    use Arrayable;

    case Draft = 'draft';
    case Published = 'published';
}

Status::names();   // ['Draft', 'Published']
Status::values();  // ['draft', 'published']
Status::toArray(); // ['Draft' => 'draft', 'Published' => 'published']
```

For a pure enum, `values()` returns the case objects and `toArray()` maps each name to its case object.

## Testing

Run the test suite in Docker:

```bash
docker compose build
docker compose run --rm app composer install
docker compose run --rm app composer test
```

Run the code style and static analysis checks:

```bash
docker compose run --rm app composer lint
docker compose run --rm app composer analyse
```

Run the tests with a coverage report:

```bash
docker compose run --rm app composer test:coverage
```

If your host user ID is not 1000, pass it when you build the image:

```bash
UID=$(id -u) GID=$(id -g) docker compose build
```

## Contributing

Development follows the project issues on GitLab.

1. Clone the repository.
2. Create a branch from `main`.
3. Install the dependencies and run the checks as described in [Testing](#testing).
4. Open a merge request that references the issue.

Please open an issue before you start a large change.

## Development and mirroring

- Primary repository: [gitlab.com/laravel-utils1/enum-utils](https://gitlab.com/laravel-utils1/enum-utils)
- A public GitHub mirror will host the repository for Packagist.

## License

The license is not yet decided. It will be chosen in a dedicated issue and added to this file.

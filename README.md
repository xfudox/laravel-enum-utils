# Laravel Enum Utils

Utilities that add features to standard PHP enums, to make them more useful and usable in Laravel projects.

## About

PHP enums are a good base for typed sets of values. This package adds small, focused tools on top of them. Each tool is a trait or attribute that you add to your own enum, so you keep full control of your enum classes.

## Features

Features are added as the related issues are implemented. See the [issue tracker](https://gitlab.com/laravel-utils1/enum-utils/-/issues) for the current status and the roadmap.

## Requirements

- PHP 8.2 or later
- Laravel 11.x, 12.x, or 13.x

Some features use Laravel application helpers, such as `app()` and `config()`. Use the package inside a full Laravel application.

## Installation

```bash
composer require xfudox/laravel-enum-utils
```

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

### Translatable

Add the `TranslationKey` attribute to enum cases, and use the `Translatable` trait to return the translations. It works with string-backed and int-backed enums.

```php
use Xfudox\LaravelEnumUtils\Attributes\TranslationKey;
use Xfudox\LaravelEnumUtils\Concerns\Translatable;

enum Status: string
{
    use Translatable;

    #[TranslationKey('enums.status.draft')]
    case Draft = 'draft';

    #[TranslationKey('enums.status.published')]
    case Published = 'published';
}

Status::Draft->translation();          // translation for the current app locale
Status::Draft->translation('it');      // translation for the given locale
Status::Draft->translationsByLocale(); // ['en' => 'Draft', 'it' => 'Bozza']
Status::translations();                // ['draft' => 'Draft', 'published' => 'Published']
Status::translations('it');            // ['draft' => 'Bozza', 'published' => 'Pubblicato']
```

The supported locales come from `config('app.supported_locales')`. If this config value is not set, the package uses `config('app.locale')` and `config('app.fallback_locale')`, without duplicates.

- `->translation()` returns the translation for the locale. If the key has no translation, it returns the case value. If the locale is not supported, it returns `null`.
- `->translationsByLocale()` returns the translations for all supported locales, keyed by locale code. Missing translations return `null`.
- `::translations()` returns the translations for all cases, keyed by case value. Missing translations return `null`. If the locale is not supported, every case returns `null`.
- All methods throw `Xfudox\LaravelEnumUtils\Exceptions\MissingTranslationKey` when a case has no `TranslationKey` attribute. `::translations()` throws if any case has no attribute.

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

## Versioning

The package follows [Semantic Versioning](https://semver.org/spec/v2.0.0.html). See the [changelog](CHANGELOG.md) for the list of changes in each release.

## Development and mirroring

- Primary repository: [gitlab.com/laravel-utils1/enum-utils](https://gitlab.com/laravel-utils1/enum-utils)
- Public GitHub mirror: [github.com/xfudox/laravel-enum-utils](https://github.com/xfudox/laravel-enum-utils)

Packagist reads the package from the GitHub mirror. Changes are made on GitLab and mirrored to GitHub.

## Release

A release is a Git tag on `main`. The tag must use the format `vMAJOR.MINOR.PATCH` (for example `v1.0.0`).

1. Update `CHANGELOG.md`.
2. Push the tag to GitLab: `git tag v1.0.0 && git push origin v1.0.0`.
3. The GitLab CI pipeline runs the lint and test jobs for the tag.
4. GitLab mirrors the tag to GitHub.
5. Packagist reads the new tag from GitHub and offers the new version.

## Security

To report a security problem, read [SECURITY.md](SECURITY.md).

## License

The package is licensed under the [MIT License](LICENSE).

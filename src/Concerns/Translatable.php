<?php

declare(strict_types=1);

namespace Xfudox\LaravelEnumUtils\Concerns;

use BackedEnum;
use Illuminate\Translation\Translator;
use ReflectionEnum;
use Xfudox\LaravelEnumUtils\Attributes\TranslationKey;
use Xfudox\LaravelEnumUtils\Exceptions\MissingTranslationKey;

/**
 * @phpstan-require-implements BackedEnum
 */
trait Translatable
{
    public function translation(?string $locale = null): ?string
    {
        $key = self::translationKeyFor($this);
        $locale ??= app()->getLocale();

        if (! in_array($locale, self::supportedLocales(), true)) {
            return null;
        }

        return self::translationFor($key, $locale) ?? (string) $this->value;
    }

    /**
     * @return array<string, ?string>
     */
    public function translationsByLocale(): array
    {
        $key = self::translationKeyFor($this);

        $translations = [];
        foreach (self::supportedLocales() as $locale) {
            $translations[$locale] = self::translationFor($key, $locale);
        }

        return $translations;
    }

    /**
     * @return array<int|string, ?string>
     */
    public static function translations(?string $locale = null): array
    {
        $keys = [];
        foreach (self::cases() as $case) {
            $keys[$case->name] = self::translationKeyFor($case);
        }

        $locale ??= app()->getLocale();
        $isSupportedLocale = in_array($locale, self::supportedLocales(), true);

        $translations = [];
        foreach (self::cases() as $case) {
            $translations[$case->value] = $isSupportedLocale
                ? self::translationFor($keys[$case->name], $locale)
                : null;
        }

        return $translations;
    }

    private static function translationKeyFor(BackedEnum $case): string
    {
        $attributes = (new ReflectionEnum($case::class))
            ->getCase($case->name)
            ->getAttributes(TranslationKey::class);

        if ($attributes === []) {
            throw MissingTranslationKey::forCase($case);
        }

        return $attributes[0]->newInstance()->key;
    }

    private static function translationFor(string $key, string $locale): ?string
    {
        /** @var Translator $translator */
        $translator = app('translator');

        if (! $translator->has($key, $locale)) {
            return null;
        }

        $translation = $translator->get($key, [], $locale);

        return is_string($translation) ? $translation : null;
    }

    /**
     * @return list<string>
     */
    private static function supportedLocales(): array
    {
        $configured = config('app.supported_locales');

        if (is_array($configured)) {
            $locales = array_filter($configured, 'is_string');
        } else {
            $locales = array_filter(
                [config('app.locale'), config('app.fallback_locale')],
                'is_string',
            );
        }

        return array_values(array_unique($locales));
    }
}

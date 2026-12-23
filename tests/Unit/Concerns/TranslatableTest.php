<?php

declare(strict_types=1);

namespace Xfudox\LaravelEnumUtils\Tests\Unit\Concerns;

use Illuminate\Translation\Translator;
use PHPUnit\Framework\Attributes\CoversTrait;
use PHPUnit\Framework\Attributes\Test;
use Xfudox\LaravelEnumUtils\Attributes\TranslationKey;
use Xfudox\LaravelEnumUtils\Concerns\Translatable;
use Xfudox\LaravelEnumUtils\Exceptions\MissingTranslationKey;
use Xfudox\LaravelEnumUtils\Tests\TestCase;

enum TranslatableStringStatus: string
{
    use Translatable;

    #[TranslationKey('enums.status.draft')]
    case Draft = 'draft';

    #[TranslationKey('enums.status.published')]
    case Published = 'published';

    #[TranslationKey('enums.status.archived')]
    case Archived = 'archived';
}

enum TranslatableIntStatus: int
{
    use Translatable;

    #[TranslationKey('enums.level.low')]
    case Low = 1;

    #[TranslationKey('enums.level.high')]
    case High = 10;
}

enum TranslatableMissingStatus: string
{
    use Translatable;

    #[TranslationKey('enums.status.draft')]
    case Draft = 'draft';

    case Published = 'published';
}

#[CoversTrait(Translatable::class)]
class TranslatableTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config()->set('app.locale', 'en');
        config()->set('app.fallback_locale', 'en');
        config()->set('app.supported_locales', ['en', 'it']);
        app()->setLocale('en');

        /** @var Translator $translator */
        $translator = app('translator');
        $translator->addLines([
            'enums.status.draft' => 'Draft',
            'enums.status.published' => 'Published',
        ], 'en');
        $translator->addLines([
            'enums.status.draft' => 'Bozza',
        ], 'it');
    }

    #[Test]
    public function instance_translation_uses_current_locale(): void
    {
        $this->assertSame('Draft', TranslatableStringStatus::Draft->translation());
    }

    #[Test]
    public function instance_translation_uses_given_locale(): void
    {
        $this->assertSame('Bozza', TranslatableStringStatus::Draft->translation('it'));
    }

    #[Test]
    public function instance_translation_applies_fallback_locale(): void
    {
        $this->assertSame(
            'Published',
            TranslatableStringStatus::Published->translation('it'),
        );
    }

    #[Test]
    public function instance_translation_returns_scalar_value_when_translation_is_missing(): void
    {
        $this->assertSame('archived', TranslatableStringStatus::Archived->translation());
        $this->assertSame('1', TranslatableIntStatus::Low->translation());
    }

    #[Test]
    public function instance_translation_returns_null_for_unsupported_locale(): void
    {
        $this->assertNull(TranslatableStringStatus::Draft->translation('fr'));
    }

    #[Test]
    public function instance_translation_throws_when_case_has_no_key(): void
    {
        $this->expectException(MissingTranslationKey::class);

        TranslatableMissingStatus::Published->translation();
    }

    #[Test]
    public function instance_translations_by_locale_returns_all_supported_locales(): void
    {
        $this->assertSame(
            [
                'en' => 'Draft',
                'it' => 'Bozza',
            ],
            TranslatableStringStatus::Draft->translationsByLocale(),
        );
    }

    #[Test]
    public function instance_translations_by_locale_returns_null_for_missing_translation(): void
    {
        $this->assertSame(
            [
                'en' => null,
                'it' => null,
            ],
            TranslatableStringStatus::Archived->translationsByLocale(),
        );
    }

    #[Test]
    public function instance_translations_by_locale_throws_when_case_has_no_key(): void
    {
        $this->expectException(MissingTranslationKey::class);

        TranslatableMissingStatus::Published->translationsByLocale();
    }

    #[Test]
    public function static_translations_returns_all_cases_keyed_by_value(): void
    {
        $this->assertSame(
            [
                'draft' => 'Draft',
                'published' => 'Published',
                'archived' => null,
            ],
            TranslatableStringStatus::translations(),
        );
    }

    #[Test]
    public function static_translations_uses_given_locale(): void
    {
        $this->assertSame(
            [
                'draft' => 'Bozza',
                'published' => 'Published',
                'archived' => null,
            ],
            TranslatableStringStatus::translations('it'),
        );
    }

    #[Test]
    public function static_translations_works_for_int_backed_enums(): void
    {
        $this->assertSame(
            [
                1 => null,
                10 => null,
            ],
            TranslatableIntStatus::translations(),
        );
    }

    #[Test]
    public function static_translations_returns_null_values_for_unsupported_locale(): void
    {
        $this->assertSame(
            [
                'draft' => null,
                'published' => null,
                'archived' => null,
            ],
            TranslatableStringStatus::translations('fr'),
        );
    }

    #[Test]
    public function static_translations_throws_when_any_case_has_no_key(): void
    {
        $this->expectException(MissingTranslationKey::class);

        TranslatableMissingStatus::translations();
    }

    #[Test]
    public function supported_locales_use_app_locale_and_fallback_locale_without_config(): void
    {
        config()->set('app.supported_locales', null);
        config()->set('app.locale', 'it');
        config()->set('app.fallback_locale', 'en');

        $this->assertSame(
            [
                'it' => 'Bozza',
                'en' => 'Draft',
            ],
            TranslatableStringStatus::Draft->translationsByLocale(),
        );
    }

    #[Test]
    public function supported_locales_without_duplicates(): void
    {
        config()->set('app.supported_locales', null);
        config()->set('app.locale', 'en');
        config()->set('app.fallback_locale', 'en');

        $this->assertSame(
            ['en' => 'Draft'],
            TranslatableStringStatus::Draft->translationsByLocale(),
        );
    }
}

<?php

declare(strict_types=1);

namespace Xfudox\LaravelEnumUtils\Tests\Unit\Attributes;

use Attribute;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use ReflectionAttribute;
use ReflectionClass;
use ReflectionProperty;
use Xfudox\LaravelEnumUtils\Attributes\TranslationKey;

enum AttributeTestStatus: string
{
    #[TranslationKey('enums.status.draft')]
    case Draft = 'draft';
}

#[CoversClass(TranslationKey::class)]
class TranslationKeyTest extends TestCase
{
    #[Test]
    public function it_targets_class_constants_and_is_not_repeatable(): void
    {
        $attributes = (new ReflectionClass(TranslationKey::class))
            ->getAttributes(Attribute::class);

        /** @var ReflectionAttribute<Attribute> $attribute */
        $attribute = $attributes[0];
        $flags = $attribute->newInstance()->flags;

        $this->assertSame(Attribute::TARGET_CLASS_CONSTANT, $flags);
    }

    #[Test]
    public function it_stores_a_readonly_string_key(): void
    {
        $attribute = new TranslationKey('enums.status.draft');

        $this->assertSame('enums.status.draft', $attribute->key);
        $this->assertTrue((new ReflectionProperty($attribute, 'key'))->isReadOnly());
    }
}

<?php

declare(strict_types=1);

namespace Xfudox\LaravelEnumUtils\Attributes;

use Attribute;

#[Attribute(Attribute::TARGET_CLASS_CONSTANT)]
final readonly class TranslationKey
{
    public function __construct(
        public string $key,
    ) {}
}

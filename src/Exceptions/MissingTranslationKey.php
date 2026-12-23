<?php

declare(strict_types=1);

namespace Xfudox\LaravelEnumUtils\Exceptions;

use RuntimeException;
use UnitEnum;

final class MissingTranslationKey extends RuntimeException
{
    public function __construct(public readonly string $case)
    {
        parent::__construct(sprintf('Enum case [%s] has no TranslationKey attribute.', $case));
    }

    public static function forCase(UnitEnum $case): self
    {
        return new self($case::class.'::'.$case->name);
    }
}

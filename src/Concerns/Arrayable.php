<?php

declare(strict_types=1);

namespace Xfudox\LaravelEnumUtils\Concerns;

trait Arrayable
{
    /**
     * @return array<string, int|string|\UnitEnum>
     */
    public static function toArray(): array
    {
        return array_combine(
            self::names(),
            self::values(),
        );
    }

    /**
     * @return list<string>
     */
    public static function names(): array
    {
        return array_column(self::cases(), 'name');
    }

    /**
     * @return list<int|string|\UnitEnum>
     */
    public static function values(): array
    {
        if (is_subclass_of(self::class, \BackedEnum::class)) {
            return array_column(self::cases(), 'value');
        }

        return self::cases();
    }
}

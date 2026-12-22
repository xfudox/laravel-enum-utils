<?php

declare(strict_types=1);

namespace Xfudox\LaravelEnumUtils\Tests\Unit\Concerns;

use PHPUnit\Framework\Attributes\CoversTrait;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Xfudox\LaravelEnumUtils\Concerns\Arrayable;

enum StringStatus: string
{
    use Arrayable;

    case Draft = 'draft';
    case Published = 'published';
}

enum IntStatus: int
{
    use Arrayable;

    case Low = 1;
    case High = 10;
}

enum PureStatus
{
    use Arrayable;

    case Draft;
    case Published;
}

#[CoversTrait(Arrayable::class)]
class ArrayableTest extends TestCase
{
    #[Test]
    public function string_backed_enum_names(): void
    {
        $this->assertSame(['Draft', 'Published'], StringStatus::names());
    }

    #[Test]
    public function string_backed_enum_values(): void
    {
        $this->assertSame(['draft', 'published'], StringStatus::values());
    }

    #[Test]
    public function string_backed_enum_to_array(): void
    {
        $this->assertSame(
            ['Draft' => 'draft', 'Published' => 'published'],
            StringStatus::toArray(),
        );
    }

    #[Test]
    public function int_backed_enum_names(): void
    {
        $this->assertSame(['Low', 'High'], IntStatus::names());
    }

    #[Test]
    public function int_backed_enum_values(): void
    {
        $this->assertSame([1, 10], IntStatus::values());
    }

    #[Test]
    public function int_backed_enum_to_array(): void
    {
        $this->assertSame(
            ['Low' => 1, 'High' => 10],
            IntStatus::toArray(),
        );
    }

    #[Test]
    public function pure_enum_names(): void
    {
        $this->assertSame(['Draft', 'Published'], PureStatus::names());
    }

    #[Test]
    public function pure_enum_values(): void
    {
        $this->assertSame([PureStatus::Draft, PureStatus::Published], PureStatus::values());
    }

    #[Test]
    public function pure_enum_to_array(): void
    {
        $this->assertSame(
            ['Draft' => PureStatus::Draft, 'Published' => PureStatus::Published],
            PureStatus::toArray(),
        );
    }
}

<?php

declare(strict_types=1);

namespace Xfudox\LaravelEnumUtils\Tests\Compatibility;

use Illuminate\Foundation\Application;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use Xfudox\LaravelEnumUtils\LaravelEnumUtilsServiceProvider;
use Xfudox\LaravelEnumUtils\Tests\TestCase;

#[CoversClass(LaravelEnumUtilsServiceProvider::class)]
class SupportedLaravelVersionTest extends TestCase
{
    /** @var list<int> */
    private const SUPPORTED_LARAVEL_MAJOR_VERSIONS = [11, 12, 13];

    #[Test]
    public function testbench_runs_on_supported_laravel_version(): void
    {
        $majorVersion = (int) explode('.', Application::VERSION)[0];

        $this->assertContains(
            $majorVersion,
            self::SUPPORTED_LARAVEL_MAJOR_VERSIONS,
            sprintf('Unsupported Laravel version: %s.', Application::VERSION)
        );
    }
}

<?php

declare(strict_types=1);

namespace Xfudox\LaravelEnumUtils\Tests\Unit;

use Illuminate\Foundation\Application;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use Xfudox\LaravelEnumUtils\LaravelEnumUtilsServiceProvider;
use Xfudox\LaravelEnumUtils\Tests\TestCase;

#[CoversClass(LaravelEnumUtilsServiceProvider::class)]
class LaravelEnumUtilsServiceProviderTest extends TestCase
{
    #[Test]
    public function service_provider_is_registered(): void
    {
        /** @var Application $app */
        $app = $this->app;

        $loadedProviders = $app->getLoadedProviders();

        $this->assertArrayHasKey(
            LaravelEnumUtilsServiceProvider::class,
            $loadedProviders,
            'The package service provider is not loaded.'
        );
    }
}

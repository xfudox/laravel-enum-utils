<?php

declare(strict_types=1);

namespace Xfudox\LaravelEnumUtils\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use Xfudox\LaravelEnumUtils\LaravelEnumUtilsServiceProvider;

abstract class TestCase extends Orchestra
{
    /**
     * @return list<class-string>
     */
    protected function getPackageProviders($app): array
    {
        return [
            LaravelEnumUtilsServiceProvider::class,
        ];
    }
}

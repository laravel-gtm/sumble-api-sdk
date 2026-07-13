<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Tests;

use LaravelGtm\SumbleSdk\Laravel\SumbleServiceProvider;
use Orchestra\Testbench\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function getPackageProviders($app): array
    {
        return [SumbleServiceProvider::class];
    }
}

<?php

declare(strict_types=1);

use LaravelGtm\SumbleSdk\SumbleConnector;
use LaravelGtm\SumbleSdk\SumbleSdk;
use LaravelGtm\SumbleSdk\Tests\TestCase;
use Saloon\Config;
use Saloon\Http\Faking\MockClient;

Config::preventStrayRequests();

uses(TestCase::class)->in('Feature');

/**
 * Build an SDK instance wired to a mock client for tests.
 */
function sumbleSdk(MockClient $mockClient): SumbleSdk
{
    $connector = new SumbleConnector('https://api.sumble.com/v8', 'test-token');
    $connector->withMockClient($mockClient);

    return new SumbleSdk($connector);
}

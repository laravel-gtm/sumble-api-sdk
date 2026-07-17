<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Resources;

use LaravelGtm\SumbleSdk\SumbleConnector;

abstract class Resource
{
    public function __construct(protected readonly SumbleConnector $connector) {}
}

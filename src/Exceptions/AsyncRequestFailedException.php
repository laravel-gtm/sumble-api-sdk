<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Exceptions;

use RuntimeException;

/**
 * An asynchronous `/people` job finished with status `failed`. Failed jobs
 * cost no credits.
 */
class AsyncRequestFailedException extends RuntimeException
{
    public function __construct(public readonly string $requestId)
    {
        parent::__construct("Sumble async request {$requestId} failed.");
    }
}

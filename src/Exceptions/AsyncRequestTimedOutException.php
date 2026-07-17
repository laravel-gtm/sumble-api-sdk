<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Exceptions;

use RuntimeException;

/**
 * An asynchronous `/people` job did not reach a terminal status before the
 * caller's timeout elapsed. The job keeps running server-side — poll again
 * with the same request id.
 */
class AsyncRequestTimedOutException extends RuntimeException
{
    public function __construct(
        public readonly string $requestId,
        public readonly int $timeoutSeconds,
    ) {
        parent::__construct("Sumble async request {$requestId} did not finish within {$timeoutSeconds} seconds.");
    }
}

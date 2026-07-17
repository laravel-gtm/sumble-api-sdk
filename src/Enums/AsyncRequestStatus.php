<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Enums;

/**
 * Status of an asynchronous `/people` job. Credits are charged once, on the
 * first poll that returns `Succeeded`; `Failed` jobs cost nothing.
 */
enum AsyncRequestStatus: string
{
    case Pending = 'pending';
    case Running = 'running';
    case Succeeded = 'succeeded';
    case Failed = 'failed';

    public function isTerminal(): bool
    {
        return $this === self::Succeeded || $this === self::Failed;
    }
}

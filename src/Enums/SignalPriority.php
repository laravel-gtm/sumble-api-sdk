<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Enums;

/**
 * Signal priorities filterable on the `/signals` endpoint. Matches the
 * `priority` field returned on each signal.
 */
enum SignalPriority: string
{
    case High = 'high';
    case Medium = 'medium';
    case Low = 'low';
}

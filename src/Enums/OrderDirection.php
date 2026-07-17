<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Enums;

/**
 * Sort direction for filter-mode searches. DESC when omitted.
 */
enum OrderDirection: string
{
    case Asc = 'ASC';
    case Desc = 'DESC';
}

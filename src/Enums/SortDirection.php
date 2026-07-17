<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Enums;

/**
 * Lowercase sort direction used by the `/jobs` related-people block
 * (`sort_direction`), unlike the uppercase `order_by_direction` fields.
 */
enum SortDirection: string
{
    case Desc = 'desc';
    case Asc = 'asc';
}

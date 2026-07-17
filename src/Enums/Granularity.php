<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Enums;

/**
 * Granularity for `technology_category` entity selections (required there,
 * disallowed elsewhere). `Aggregate` rolls the category up into one set of
 * counts; `Exploded` decomposes into per-component-technology counts — and
 * multiplies the metric credit cost by the number of technologies.
 */
enum Granularity: string
{
    case Aggregate = 'aggregate';
    case Exploded = 'exploded';
}

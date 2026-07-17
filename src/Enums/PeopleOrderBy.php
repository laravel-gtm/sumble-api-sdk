<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Enums;

/**
 * Sortable columns on the `/people` endpoint (filter mode only).
 *
 * `PersonScore` sorts by ICP match, includes (and charges for) the
 * `person_score` attribute on every row, requires the filter to resolve to
 * exactly one organization plus an ICP configured, and only supports
 * descending order.
 */
enum PeopleOrderBy: string
{
    case PersonScore = 'person_score';
    case StartDate = 'start_date';
    case JobLevel = 'job_level';
}

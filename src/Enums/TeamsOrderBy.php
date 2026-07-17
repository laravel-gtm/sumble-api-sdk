<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Enums;

/**
 * Sortable columns on the `/teams` endpoint (filter mode only). Default:
 * `jobs_count`, descending. Sorting by `score` requires exactly one
 * organization in scope and an ICP configured for your account.
 */
enum TeamsOrderBy: string
{
    case JobsCount = 'jobs_count';
    case FirstActivity = 'first_activity';
    case LastActivity = 'last_activity';
    case Score = 'score';
}

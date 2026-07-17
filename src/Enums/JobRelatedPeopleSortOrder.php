<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Enums;

/**
 * How related people are ranked on the `/jobs` endpoint: `Score` (similarity
 * score, the default; ties broken by seniority) or `Level` (seniority; ties
 * broken by score).
 */
enum JobRelatedPeopleSortOrder: string
{
    case Score = 'score';
    case Level = 'level';
}

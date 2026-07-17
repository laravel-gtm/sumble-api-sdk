<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Enums;

/**
 * Sortable columns on the `/organizations` endpoint (filter mode only).
 *
 * `PeopleConcentration` and `PeopleCountGrowth1y` require `order_by_job_function`;
 * `JobPostConcentration` requires `order_by_advanced_query`.
 */
enum OrganizationOrderBy: string
{
    case Industry = 'industry';
    case EmployeeCount = 'employee_count';
    case EmployeeCountInt = 'employee_count_int';
    case FirstActivityTime = 'first_activity_time';
    case LastActivityTime = 'last_activity_time';
    case JobsCount = 'jobs_count';
    case TeamsCount = 'teams_count';
    case PeopleCount = 'people_count';
    case JobsCountGrowth6mo = 'jobs_count_growth_6mo';
    case CloudSpendEstimateMillionsUsd = 'cloud_spend_estimate_millions_usd';
    case AccountScore = 'account_score';
    case PeopleConcentration = 'people_concentration';
    case PeopleCountGrowth1y = 'people_count_growth_1y';
    case JobPostConcentration = 'job_post_concentration';
}

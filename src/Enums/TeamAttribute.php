<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Enums;

/**
 * Team attributes selectable on the `/teams` endpoint.
 *
 * `team_id`, `name`, and `sumble_url` are always included for free. `score` is
 * the ICP match score and requires an ICP configured for your account
 * (`"all"` skips it otherwise instead of erroring).
 */
enum TeamAttribute: string
{
    case Organization = 'organization';
    case Breadcrumbs = 'breadcrumbs';
    case JobsCount = 'jobs_count';
    case TechnologyList = 'technology_list';
    case JobFunctionList = 'job_function_list';
    case LocationList = 'location_list';
    case FirstActivity = 'first_activity';
    case LastActivity = 'last_activity';
    case Score = 'score';
}

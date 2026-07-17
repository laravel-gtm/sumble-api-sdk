<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Enums;

/**
 * Job attributes selectable on the `/jobs` endpoint.
 *
 * `job_id` and `sumble_url` are always included for free; `title` is free when
 * requested. `description` returns the full posting text (limited to 200 input
 * jobs per request).
 */
enum JobAttribute: string
{
    case Title = 'title';
    case Description = 'description';
    case Location = 'location';
    case PostedDate = 'posted_date';
    case Organization = 'organization';
    case Technologies = 'technologies';
    case Teams = 'teams';
    case JobFunctions = 'job_functions';
    case JobLevels = 'job_levels';
    case Projects = 'projects';
}

<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Enums;

/**
 * Job components selectable per posting on the `/teams` endpoint's
 * `select.job_posts` block. Mirrors the unified jobs endpoint; never includes
 * the full description (fetch that from `/jobs` with the returned job ids).
 */
enum JobPostComponent: string
{
    case JobDetails = 'job_details';
    case Technologies = 'technologies';
    case JobFunctions = 'job_functions';
    case JobLevel = 'job_level';
}

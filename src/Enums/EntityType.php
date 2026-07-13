<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Enums;

/**
 * Entity types that organization metrics can be enriched against.
 *
 * Use `Technology` with a term like "Laravel" to surface an account's
 * job-posting footprint for a given stack.
 */
enum EntityType: string
{
    case JobFunction = 'job_function';
    case Technology = 'technology';
    case Project = 'project';
    case AdvancedQuery = 'advanced_query';
    case TechnologyCategory = 'technology_category';
}

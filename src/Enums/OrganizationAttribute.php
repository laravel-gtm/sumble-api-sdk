<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Enums;

/**
 * Baseline organization attributes selectable on the `/organizations` endpoint.
 *
 * The first five (id, slug, name, url) plus `sumble_url` are free; the remainder
 * cost one credit each per matched organization.
 */
enum OrganizationAttribute: string
{
    case Id = 'id';
    case Slug = 'slug';
    case Name = 'name';
    case Url = 'url';
    case EmployeeCount = 'employee_count';
    case Industry = 'industry';
    case JobsCount = 'jobs_count';
    case TeamsCount = 'teams_count';
    case HeadquartersCountry = 'headquarters_country';
    case SumbleScore = 'sumble_score';
    case SumbleUrl = 'sumble_url';
    case ParentId = 'parent_id';
    case SubsidiaryIds = 'subsidiary_ids';
    case Tags = 'tags';
    case AccountStatus = 'account_status';
    case FundingTotalRaised = 'funding_total_raised';
    case FundingValuation = 'funding_valuation';
    case FundingLastRoundRaised = 'funding_last_round_raised';
    case FundingLastRoundType = 'funding_last_round_type';
    case FundingLastRoundDate = 'funding_last_round_date';
}

<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\Organizations;

use LaravelGtm\SumbleSdk\Responses\Concerns\HydratesData;

/**
 * Baseline attributes returned for a matched organization. Every field is
 * nullable — only the attributes requested via the `select` block are populated.
 */
final readonly class OrganizationAttributes
{
    use HydratesData;

    /**
     * @param  list<int>|null  $subsidiaryIds
     * @param  list<string>|null  $tags
     * @param  string|null  $accountStatus  'customer', 'prospect', or 'not_in_crm'; only populated with a linked CRM seat.
     */
    public function __construct(
        public ?int $id,
        public ?string $slug,
        public ?string $name,
        public ?string $url,
        public ?int $employeeCount,
        public ?string $industry,
        public ?int $jobsCount,
        public ?int $teamsCount,
        public ?string $headquartersCountry,
        public ?float $sumbleScore,
        public ?string $sumbleUrl,
        public ?int $parentId,
        public ?array $subsidiaryIds,
        public ?array $tags,
        public ?string $accountStatus,
        public ?int $fundingTotalRaised,
        public ?int $fundingValuation,
        public ?int $fundingLastRoundRaised,
        public ?string $fundingLastRoundType,
        public ?string $fundingLastRoundDate,
        public ?float $cloudSpendEstimateMillionsUsd,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: self::intOrNull($data, 'id'),
            slug: self::stringOrNull($data, 'slug'),
            name: self::stringOrNull($data, 'name'),
            url: self::stringOrNull($data, 'url'),
            employeeCount: self::intOrNull($data, 'employee_count'),
            industry: self::stringOrNull($data, 'industry'),
            jobsCount: self::intOrNull($data, 'jobs_count'),
            teamsCount: self::intOrNull($data, 'teams_count'),
            headquartersCountry: self::stringOrNull($data, 'headquarters_country'),
            sumbleScore: self::floatOrNull($data, 'sumble_score'),
            sumbleUrl: self::stringOrNull($data, 'sumble_url'),
            parentId: self::intOrNull($data, 'parent_id'),
            subsidiaryIds: self::intListOrNull($data['subsidiary_ids'] ?? null),
            tags: self::stringListOrNull($data['tags'] ?? null),
            accountStatus: self::stringOrNull($data, 'account_status'),
            fundingTotalRaised: self::intOrNull($data, 'funding_total_raised'),
            fundingValuation: self::intOrNull($data, 'funding_valuation'),
            fundingLastRoundRaised: self::intOrNull($data, 'funding_last_round_raised'),
            fundingLastRoundType: self::stringOrNull($data, 'funding_last_round_type'),
            fundingLastRoundDate: self::stringOrNull($data, 'funding_last_round_date'),
            cloudSpendEstimateMillionsUsd: self::floatOrNull($data, 'cloud_spend_estimate_millions_usd'),
        );
    }
}

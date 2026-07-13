<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses;

/**
 * Baseline attributes returned for a matched organization. Every field is
 * nullable — only the attributes requested via the `select` block are populated.
 */
final readonly class OrganizationAttributes
{
    /**
     * @param  list<int>|null  $subsidiaryIds
     * @param  list<string>|null  $tags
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
            id: isset($data['id']) ? (int) $data['id'] : null,
            slug: isset($data['slug']) ? (string) $data['slug'] : null,
            name: isset($data['name']) ? (string) $data['name'] : null,
            url: isset($data['url']) ? (string) $data['url'] : null,
            employeeCount: isset($data['employee_count']) ? (int) $data['employee_count'] : null,
            industry: isset($data['industry']) ? (string) $data['industry'] : null,
            jobsCount: isset($data['jobs_count']) ? (int) $data['jobs_count'] : null,
            teamsCount: isset($data['teams_count']) ? (int) $data['teams_count'] : null,
            headquartersCountry: isset($data['headquarters_country']) ? (string) $data['headquarters_country'] : null,
            sumbleScore: isset($data['sumble_score']) ? (float) $data['sumble_score'] : null,
            sumbleUrl: isset($data['sumble_url']) ? (string) $data['sumble_url'] : null,
            parentId: isset($data['parent_id']) ? (int) $data['parent_id'] : null,
            subsidiaryIds: self::intList($data['subsidiary_ids'] ?? null),
            tags: self::stringList($data['tags'] ?? null),
            accountStatus: isset($data['account_status']) ? (string) $data['account_status'] : null,
            fundingTotalRaised: isset($data['funding_total_raised']) ? (int) $data['funding_total_raised'] : null,
            fundingValuation: isset($data['funding_valuation']) ? (int) $data['funding_valuation'] : null,
            fundingLastRoundRaised: isset($data['funding_last_round_raised']) ? (int) $data['funding_last_round_raised'] : null,
            fundingLastRoundType: isset($data['funding_last_round_type']) ? (string) $data['funding_last_round_type'] : null,
            fundingLastRoundDate: isset($data['funding_last_round_date']) ? (string) $data['funding_last_round_date'] : null,
            cloudSpendEstimateMillionsUsd: isset($data['cloud_spend_estimate_millions_usd']) ? (float) $data['cloud_spend_estimate_millions_usd'] : null,
        );
    }

    /**
     * @return list<int>|null
     */
    private static function intList(mixed $value): ?array
    {
        if (! is_array($value)) {
            return null;
        }

        return array_values(array_map(static fn (mixed $item): int => (int) $item, $value));
    }

    /**
     * @return list<string>|null
     */
    private static function stringList(mixed $value): ?array
    {
        if (! is_array($value)) {
            return null;
        }

        return array_values(array_map(static fn (mixed $item): string => (string) $item, $value));
    }
}

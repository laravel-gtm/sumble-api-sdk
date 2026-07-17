<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\Organizations;

use LaravelGtm\SumbleSdk\Responses\Concerns\HydratesData;

/**
 * A per-entity metric result for a matched organization (e.g. the number of
 * job posts mentioning a technology). All metrics are nullable — only the
 * requested metrics are populated, and each count comes with a deep link to
 * the underlying data in Sumble.
 */
final readonly class EntityResult
{
    use HydratesData;

    /**
     * @param  list<EntityResult>|null  $components  Per-component breakdown (technology_category, exploded).
     */
    public function __construct(
        public string $type,
        public string $term,
        public ?int $jobPostCount,
        public ?string $jobPostCountUrl,
        public ?int $jobPostUsedCount,
        public ?int $teamCount,
        public ?string $teamCountUrl,
        public ?int $peopleCount,
        public ?string $peopleCountUrl,
        public ?float $jobPostConcentration,
        public ?float $peopleConcentration,
        public ?float $peopleCountGrowth1y,
        public ?string $peopleCountGrowth1yUrl,
        public ?float $jobPostCountGrowth1y,
        public ?string $jobPostCountGrowth1yUrl,
        public ?string $granularity,
        public ?array $components,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            type: (string) ($data['type'] ?? ''),
            term: (string) ($data['term'] ?? ''),
            jobPostCount: self::intOrNull($data, 'job_post_count'),
            jobPostCountUrl: self::stringOrNull($data, 'job_post_count_url'),
            jobPostUsedCount: self::intOrNull($data, 'job_post_used_count'),
            teamCount: self::intOrNull($data, 'team_count'),
            teamCountUrl: self::stringOrNull($data, 'team_count_url'),
            peopleCount: self::intOrNull($data, 'people_count'),
            peopleCountUrl: self::stringOrNull($data, 'people_count_url'),
            jobPostConcentration: self::floatOrNull($data, 'job_post_concentration'),
            peopleConcentration: self::floatOrNull($data, 'people_concentration'),
            peopleCountGrowth1y: self::floatOrNull($data, 'people_count_growth_1y'),
            peopleCountGrowth1yUrl: self::stringOrNull($data, 'people_count_growth_1y_url'),
            jobPostCountGrowth1y: self::floatOrNull($data, 'job_post_count_growth_1y'),
            jobPostCountGrowth1yUrl: self::stringOrNull($data, 'job_post_count_growth_1y_url'),
            granularity: self::stringOrNull($data, 'granularity'),
            components: self::mapObjectsOrNull($data['components'] ?? null, self::fromArray(...)),
        );
    }
}

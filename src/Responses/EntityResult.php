<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses;

/**
 * A per-entity metric result for a matched organization (e.g. the number of
 * job posts mentioning a technology). All metrics are nullable.
 */
final readonly class EntityResult
{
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
        $components = null;

        if (isset($data['components']) && is_array($data['components'])) {
            $components = [];

            foreach ($data['components'] as $component) {
                if (is_array($component)) {
                    /** @var array<string, mixed> $component */
                    $components[] = self::fromArray($component);
                }
            }
        }

        return new self(
            type: (string) ($data['type'] ?? ''),
            term: (string) ($data['term'] ?? ''),
            jobPostCount: isset($data['job_post_count']) ? (int) $data['job_post_count'] : null,
            jobPostCountUrl: isset($data['job_post_count_url']) ? (string) $data['job_post_count_url'] : null,
            jobPostUsedCount: isset($data['job_post_used_count']) ? (int) $data['job_post_used_count'] : null,
            teamCount: isset($data['team_count']) ? (int) $data['team_count'] : null,
            teamCountUrl: isset($data['team_count_url']) ? (string) $data['team_count_url'] : null,
            peopleCount: isset($data['people_count']) ? (int) $data['people_count'] : null,
            peopleCountUrl: isset($data['people_count_url']) ? (string) $data['people_count_url'] : null,
            jobPostConcentration: isset($data['job_post_concentration']) ? (float) $data['job_post_concentration'] : null,
            peopleConcentration: isset($data['people_concentration']) ? (float) $data['people_concentration'] : null,
            peopleCountGrowth1y: isset($data['people_count_growth_1y']) ? (float) $data['people_count_growth_1y'] : null,
            peopleCountGrowth1yUrl: isset($data['people_count_growth_1y_url']) ? (string) $data['people_count_growth_1y_url'] : null,
            jobPostCountGrowth1y: isset($data['job_post_count_growth_1y']) ? (float) $data['job_post_count_growth_1y'] : null,
            jobPostCountGrowth1yUrl: isset($data['job_post_count_growth_1y_url']) ? (string) $data['job_post_count_growth_1y_url'] : null,
            granularity: isset($data['granularity']) ? (string) $data['granularity'] : null,
            components: $components,
        );
    }
}

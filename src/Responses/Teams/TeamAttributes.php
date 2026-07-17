<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\Teams;

use LaravelGtm\SumbleSdk\Responses\Concerns\HydratesData;

/**
 * Team attributes. Every field is nullable — only the attributes requested via
 * the `select` block are populated. The aggregated lists are all-time even
 * when a `since` window is applied to the activity metrics.
 */
final readonly class TeamAttributes
{
    use HydratesData;

    /**
     * @param  list<TeamBreadcrumb>|null  $breadcrumbs  Parent-team chain from the root to this team.
     * @param  list<TeamTechnology>|null  $technologyList
     * @param  list<TeamJobFunction>|null  $jobFunctionList
     * @param  list<TeamLocation>|null  $locationList
     */
    public function __construct(
        public ?TeamOrganization $organization,
        public ?array $breadcrumbs,
        public ?int $jobsCount,
        public ?array $technologyList,
        public ?array $jobFunctionList,
        public ?array $locationList,
        public ?string $firstActivity,
        public ?string $lastActivity,
        public ?TeamScore $score,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        $organization = self::nestedOrNull($data, 'organization');
        $score = self::nestedOrNull($data, 'score');

        return new self(
            organization: $organization !== null ? TeamOrganization::fromArray($organization) : null,
            breadcrumbs: self::mapObjectsOrNull($data['breadcrumbs'] ?? null, TeamBreadcrumb::fromArray(...)),
            jobsCount: self::intOrNull($data, 'jobs_count'),
            technologyList: self::mapObjectsOrNull($data['technology_list'] ?? null, TeamTechnology::fromArray(...)),
            jobFunctionList: self::mapObjectsOrNull($data['job_function_list'] ?? null, TeamJobFunction::fromArray(...)),
            locationList: self::mapObjectsOrNull($data['location_list'] ?? null, TeamLocation::fromArray(...)),
            firstActivity: self::stringOrNull($data, 'first_activity'),
            lastActivity: self::stringOrNull($data, 'last_activity'),
            score: $score !== null ? TeamScore::fromArray($score) : null,
        );
    }
}

<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\Jobs;

use LaravelGtm\SumbleSdk\Responses\Concerns\HydratesData;

/**
 * Job attributes. Every field is nullable — only the attributes requested via
 * the `select` block are populated. Extracted-entity lists are empty (not
 * null) when requested but nothing was extracted.
 */
final readonly class JobAttributes
{
    use HydratesData;

    /**
     * @param  list<JobTechnology>|null  $technologies
     * @param  list<JobTeam>|null  $teams
     * @param  list<JobFunction>|null  $jobFunctions
     * @param  list<JobLevel>|null  $jobLevels
     * @param  list<JobProject>|null  $projects
     */
    public function __construct(
        public ?string $title,
        public ?string $description,
        public ?string $location,
        public ?string $postedDate,
        public ?JobOrganization $organization,
        public ?array $technologies,
        public ?array $teams,
        public ?array $jobFunctions,
        public ?array $jobLevels,
        public ?array $projects,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        $organization = self::nestedOrNull($data, 'organization');

        return new self(
            title: self::stringOrNull($data, 'title'),
            description: self::stringOrNull($data, 'description'),
            location: self::stringOrNull($data, 'location'),
            postedDate: self::stringOrNull($data, 'posted_date'),
            organization: $organization !== null ? JobOrganization::fromArray($organization) : null,
            technologies: self::mapObjectsOrNull($data['technologies'] ?? null, JobTechnology::fromArray(...)),
            teams: self::mapObjectsOrNull($data['teams'] ?? null, JobTeam::fromArray(...)),
            jobFunctions: self::mapObjectsOrNull($data['job_functions'] ?? null, JobFunction::fromArray(...)),
            jobLevels: self::mapObjectsOrNull($data['job_levels'] ?? null, JobLevel::fromArray(...)),
            projects: self::mapObjectsOrNull($data['projects'] ?? null, JobProject::fromArray(...)),
        );
    }
}

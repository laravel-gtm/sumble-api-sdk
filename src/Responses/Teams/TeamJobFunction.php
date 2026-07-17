<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\Teams;

use LaravelGtm\SumbleSdk\Responses\Concerns\HydratesData;

/**
 * A job function a team hires for, aggregated from its job postings (all-time).
 */
final readonly class TeamJobFunction
{
    use HydratesData;

    /**
     * @param  int|null  $jobsCount  Job postings hiring for this job function for the team.
     */
    public function __construct(
        public string $name,
        public string $slug,
        public ?int $jobsCount,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            name: (string) ($data['name'] ?? ''),
            slug: (string) ($data['slug'] ?? ''),
            jobsCount: self::intOrNull($data, 'jobs_count'),
        );
    }
}

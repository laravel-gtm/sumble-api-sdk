<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\Teams;

use LaravelGtm\SumbleSdk\Responses\Concerns\HydratesData;

/**
 * A location where a team operates, derived from its job postings (all-time).
 */
final readonly class TeamLocation
{
    use HydratesData;

    /**
     * @param  int|null  $jobsCount  Job postings for the team in this location.
     */
    public function __construct(
        public string $name,
        public ?int $jobsCount,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            name: (string) ($data['name'] ?? ''),
            jobsCount: self::intOrNull($data, 'jobs_count'),
        );
    }
}

<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\Teams;

use LaravelGtm\SumbleSdk\Responses\Concerns\HydratesData;

/**
 * A technology a team uses, aggregated from its job postings (all-time).
 */
final readonly class TeamTechnology
{
    use HydratesData;

    /**
     * @param  bool  $used  True when the team's postings indicate the technology is used, not merely mentioned.
     * @param  int|null  $jobsCount  Job postings mentioning this technology for the team.
     */
    public function __construct(
        public string $name,
        public string $slug,
        public bool $used,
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
            used: (bool) ($data['used'] ?? false),
            jobsCount: self::intOrNull($data, 'jobs_count'),
        );
    }
}

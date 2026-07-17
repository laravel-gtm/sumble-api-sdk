<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\Teams;

use LaravelGtm\SumbleSdk\Responses\Concerns\HydratesData;
use LaravelGtm\SumbleSdk\Responses\Jobs\JobAttributes;

/**
 * A job posting mentioning a team, with the requested job components.
 * The full description is never included — fetch it from `/jobs` using
 * `jobId`.
 */
final readonly class TeamJobPostRow
{
    use HydratesData;

    public function __construct(
        public int $jobId,
        public ?string $sumbleUrl,
        public ?JobAttributes $attributes,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        $attributes = self::nestedOrNull($data, 'attributes');

        return new self(
            jobId: (int) ($data['job_id'] ?? 0),
            sumbleUrl: self::stringOrNull($data, 'sumble_url'),
            attributes: $attributes !== null ? JobAttributes::fromArray($attributes) : null,
        );
    }
}

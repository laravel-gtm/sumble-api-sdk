<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\Jobs;

use LaravelGtm\SumbleSdk\Responses\Concerns\HydratesData;

/**
 * A team extracted from a job posting. Pass `teamId` to the `/teams`
 * endpoint to enrich it.
 */
final readonly class JobTeam
{
    use HydratesData;

    public function __construct(
        public int $teamId,
        public string $name,
        public string $slug,
        public ?string $sumbleUrl,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            teamId: (int) ($data['team_id'] ?? 0),
            name: (string) ($data['name'] ?? ''),
            slug: (string) ($data['slug'] ?? ''),
            sumbleUrl: self::stringOrNull($data, 'sumble_url'),
        );
    }
}

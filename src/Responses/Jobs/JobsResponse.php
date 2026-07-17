<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\Jobs;

use LaravelGtm\SumbleSdk\Responses\Concerns\HydratesData;

/**
 * Response from `POST /jobs`.
 */
final readonly class JobsResponse
{
    use HydratesData;

    /**
     * @param  list<JobRow>  $jobs
     * @param  int|null  $matchedCount  List mode only: how many input entries matched a Sumble job.
     */
    public function __construct(
        public string $id,
        public int $creditsUsed,
        public int $creditsRemaining,
        public array $jobs,
        public int $total,
        public ?int $matchedCount,
        public ?string $sourceDataUrl,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) ($data['id'] ?? ''),
            creditsUsed: (int) ($data['credits_used'] ?? 0),
            creditsRemaining: (int) ($data['credits_remaining'] ?? 0),
            jobs: self::mapObjects($data['jobs'] ?? null, JobRow::fromArray(...)),
            total: (int) ($data['total'] ?? 0),
            matchedCount: self::intOrNull($data, 'matched_count'),
            sourceDataUrl: self::stringOrNull($data, 'source_data_url'),
        );
    }
}

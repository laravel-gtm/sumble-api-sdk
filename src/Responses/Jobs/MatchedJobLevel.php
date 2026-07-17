<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\Jobs;

/**
 * A canonical Sumble job level resolved from a job title. `levelRank` orders
 * levels from individual contributor to executive.
 */
final readonly class MatchedJobLevel
{
    public function __construct(
        public int $id,
        public string $name,
        public int $levelRank,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            name: (string) ($data['name'] ?? ''),
            levelRank: (int) ($data['level_rank'] ?? 0),
        );
    }
}

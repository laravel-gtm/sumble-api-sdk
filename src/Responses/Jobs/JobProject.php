<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\Jobs;

use LaravelGtm\SumbleSdk\Responses\Concerns\HydratesData;

/**
 * A project extracted from a job posting.
 */
final readonly class JobProject
{
    use HydratesData;

    public function __construct(
        public string $name,
        public string $slug,
        public ?string $goal,
        public ?string $sumbleUrl,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            name: (string) ($data['name'] ?? ''),
            slug: (string) ($data['slug'] ?? ''),
            goal: self::stringOrNull($data, 'goal'),
            sumbleUrl: self::stringOrNull($data, 'sumble_url'),
        );
    }
}

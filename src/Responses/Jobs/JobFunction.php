<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\Jobs;

use LaravelGtm\SumbleSdk\Responses\Concerns\HydratesData;

/**
 * A job function classified from a job posting.
 */
final readonly class JobFunction
{
    use HydratesData;

    public function __construct(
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
            name: (string) ($data['name'] ?? ''),
            slug: (string) ($data['slug'] ?? ''),
            sumbleUrl: self::stringOrNull($data, 'sumble_url'),
        );
    }
}

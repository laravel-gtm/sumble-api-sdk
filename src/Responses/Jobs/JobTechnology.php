<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\Jobs;

use LaravelGtm\SumbleSdk\Responses\Concerns\HydratesData;

/**
 * A technology extracted from a job posting. `used` is true when the posting
 * indicates the technology is used by the team, not merely mentioned.
 */
final readonly class JobTechnology
{
    use HydratesData;

    public function __construct(
        public string $name,
        public string $slug,
        public bool $used,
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
            used: (bool) ($data['used'] ?? false),
            sumbleUrl: self::stringOrNull($data, 'sumble_url'),
        );
    }
}

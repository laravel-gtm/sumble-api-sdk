<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\Jobs;

use LaravelGtm\SumbleSdk\Responses\Concerns\HydratesData;

/**
 * The organization behind a job posting.
 */
final readonly class JobOrganization
{
    use HydratesData;

    public function __construct(
        public int $organizationId,
        public ?string $name,
        public ?string $domain,
        public ?string $sumbleUrl,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            organizationId: (int) ($data['organization_id'] ?? 0),
            name: self::stringOrNull($data, 'name'),
            domain: self::stringOrNull($data, 'domain'),
            sumbleUrl: self::stringOrNull($data, 'sumble_url'),
        );
    }
}

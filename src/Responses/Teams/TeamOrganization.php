<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\Teams;

use LaravelGtm\SumbleSdk\Responses\Concerns\HydratesData;

/**
 * The organization a team belongs to.
 */
final readonly class TeamOrganization
{
    use HydratesData;

    public function __construct(
        public int $organizationId,
        public ?string $name,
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
            sumbleUrl: self::stringOrNull($data, 'sumble_url'),
        );
    }
}

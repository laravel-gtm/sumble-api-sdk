<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\People;

use LaravelGtm\SumbleSdk\Responses\Concerns\HydratesData;

/**
 * The organization a person currently works at.
 */
final readonly class CurrentEmployer
{
    use HydratesData;

    /**
     * @param  string|null  $startDate  Start of the person's current role (YYYY-MM).
     */
    public function __construct(
        public int $organizationId,
        public ?string $name,
        public ?string $startDate,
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
            startDate: self::stringOrNull($data, 'start_date'),
            sumbleUrl: self::stringOrNull($data, 'sumble_url'),
        );
    }
}

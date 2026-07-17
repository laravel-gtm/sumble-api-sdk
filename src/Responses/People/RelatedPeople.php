<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\People;

use LaravelGtm\SumbleSdk\Responses\Concerns\HydratesData;

/**
 * Related people for a matched person on the `/people` endpoint. Each
 * direction is present only when requested.
 */
final readonly class RelatedPeople
{
    use HydratesData;

    /**
     * @param  list<RelatedPersonRow>|null  $managers
     * @param  list<RelatedPersonRow>|null  $directReports
     */
    public function __construct(
        public ?array $managers,
        public ?array $directReports,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            managers: self::mapObjectsOrNull($data['managers'] ?? null, RelatedPersonRow::fromArray(...)),
            directReports: self::mapObjectsOrNull($data['direct_reports'] ?? null, RelatedPersonRow::fromArray(...)),
        );
    }
}

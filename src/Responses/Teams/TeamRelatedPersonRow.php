<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\Teams;

use LaravelGtm\SumbleSdk\Responses\Concerns\HydratesData;
use LaravelGtm\SumbleSdk\Responses\People\PersonAttributes;

/**
 * A person associated with a team, with an optional person-team match score
 * breakdown.
 */
final readonly class TeamRelatedPersonRow
{
    use HydratesData;

    public function __construct(
        public int $personId,
        public string $sumbleUrl,
        public ?TeamMembershipConfidence $confidence,
        public ?PersonAttributes $attributes,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        $confidence = self::nestedOrNull($data, 'confidence');
        $attributes = self::nestedOrNull($data, 'attributes');

        return new self(
            personId: (int) ($data['person_id'] ?? 0),
            sumbleUrl: (string) ($data['sumble_url'] ?? ''),
            confidence: $confidence !== null ? TeamMembershipConfidence::fromArray($confidence) : null,
            attributes: $attributes !== null ? PersonAttributes::fromArray($attributes) : null,
        );
    }
}

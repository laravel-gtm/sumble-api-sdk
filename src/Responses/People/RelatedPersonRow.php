<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\People;

use LaravelGtm\SumbleSdk\Responses\Concerns\HydratesData;

/**
 * A related person (inferred manager/direct report on `/people`, or scored
 * hiring manager/team member on `/jobs`), with an optional relationship
 * confidence breakdown.
 */
final readonly class RelatedPersonRow
{
    use HydratesData;

    public function __construct(
        public int $personId,
        public string $sumbleUrl,
        public ?RelatedPersonConfidence $confidence,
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
            confidence: $confidence !== null ? RelatedPersonConfidence::fromArray($confidence) : null,
            attributes: $attributes !== null ? PersonAttributes::fromArray($attributes) : null,
        );
    }
}

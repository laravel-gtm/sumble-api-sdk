<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\People;

use LaravelGtm\SumbleSdk\Responses\Concerns\HydratesData;
use LaravelGtm\SumbleSdk\ValueObjects\PersonInput;

/**
 * A single person result: the echoed input (list mode only), the resolved
 * person id and Sumble profile URL, the requested attributes, and any
 * requested related people.
 */
final readonly class PersonRow
{
    use HydratesData;

    public function __construct(
        public ?PersonInput $input,
        public ?int $personId,
        public ?string $sumbleUrl,
        public ?PersonAttributes $attributes,
        public ?RelatedPeople $relatedPeople,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        $input = self::nestedOrNull($data, 'input');
        $attributes = self::nestedOrNull($data, 'attributes');
        $relatedPeople = self::nestedOrNull($data, 'related_people');

        return new self(
            input: $input !== null ? PersonInput::fromArray($input) : null,
            personId: self::intOrNull($data, 'person_id'),
            sumbleUrl: self::stringOrNull($data, 'sumble_url'),
            attributes: $attributes !== null ? PersonAttributes::fromArray($attributes) : null,
            relatedPeople: $relatedPeople !== null ? RelatedPeople::fromArray($relatedPeople) : null,
        );
    }

    /**
     * Whether the input entry resolved to a Sumble person.
     */
    public function matched(): bool
    {
        return $this->personId !== null;
    }
}

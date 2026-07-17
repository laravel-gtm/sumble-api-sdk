<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\ValueObjects;

use InvalidArgumentException;
use LaravelGtm\SumbleSdk\Enums\PersonAttribute;
use LaravelGtm\SumbleSdk\Enums\RelatedPeopleDirection;

/**
 * `select.related_people` block for the `/people` endpoint: inferred managers
 * and/or direct reports for each matched person. List mode only, for at most
 * 25 people per request; each related person returned costs 1 credit.
 */
final readonly class RelatedPeopleSelection
{
    /**
     * @param  list<RelatedPeopleDirection>  $direction  Which hierarchy direction(s) to return (at least one).
     * @param  list<PersonAttribute>|'all'  $attributes  Attributes per related person. Contact attributes and `person_score` are unavailable here; `confidence` is only available here.
     */
    public function __construct(
        public array $direction,
        public array|string $attributes = [],
    ) {
        if ($direction === []) {
            throw new InvalidArgumentException('At least one direction must be provided.');
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'direction' => array_map(
                static fn (RelatedPeopleDirection $direction): string => $direction->value,
                $this->direction,
            ),
            'attributes' => is_string($this->attributes) ? $this->attributes : array_map(
                static fn (PersonAttribute $attribute): string => $attribute->value,
                $this->attributes,
            ),
        ];
    }
}

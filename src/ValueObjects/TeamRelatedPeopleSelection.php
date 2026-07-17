<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\ValueObjects;

use LaravelGtm\SumbleSdk\Enums\PersonAttribute;

/**
 * `select.related_people` block for the `/teams` endpoint: the people
 * associated with each team, each with a person-team match score. Available in
 * both modes, for up to 25 teams per request; each related person returned
 * costs 1 credit.
 */
final readonly class TeamRelatedPeopleSelection
{
    /**
     * @param  list<PersonAttribute>|'all'  $attributes  Attributes per related person. Contact attributes and `person_score` are unavailable here; `confidence` (the person-team match score breakdown) is only available here.
     * @param  int  $maxPerTeam  Maximum related people per team (1–100, default 10).
     */
    public function __construct(
        public array|string $attributes = [],
        public int $maxPerTeam = 10,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'attributes' => is_string($this->attributes) ? $this->attributes : array_map(
                static fn (PersonAttribute $attribute): string => $attribute->value,
                $this->attributes,
            ),
            'max_per_team' => $this->maxPerTeam,
        ];
    }
}

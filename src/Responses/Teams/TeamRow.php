<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\Teams;

use LaravelGtm\SumbleSdk\Responses\Concerns\HydratesData;

/**
 * A single team result: the echoed input id (list mode only), the team id,
 * name and Sumble URL (always free), the requested attributes, and any
 * requested related people and job posts.
 */
final readonly class TeamRow
{
    use HydratesData;

    /**
     * @param  int|null  $input  The input team id this row corresponds to (list mode only).
     * @param  list<TeamRelatedPersonRow>|null  $relatedPeople  Present (possibly empty) when requested and the team matched.
     * @param  list<TeamJobPostRow>|null  $jobPosts  Present (possibly empty) when requested and the team matched.
     */
    public function __construct(
        public ?int $input,
        public ?int $teamId,
        public ?string $name,
        public ?string $sumbleUrl,
        public ?TeamAttributes $attributes,
        public ?array $relatedPeople,
        public ?array $jobPosts,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        $attributes = self::nestedOrNull($data, 'attributes');

        return new self(
            input: self::intOrNull($data, 'input'),
            teamId: self::intOrNull($data, 'team_id'),
            name: self::stringOrNull($data, 'name'),
            sumbleUrl: self::stringOrNull($data, 'sumble_url'),
            attributes: $attributes !== null ? TeamAttributes::fromArray($attributes) : null,
            relatedPeople: self::mapObjectsOrNull($data['related_people'] ?? null, TeamRelatedPersonRow::fromArray(...)),
            jobPosts: self::mapObjectsOrNull($data['job_posts'] ?? null, TeamJobPostRow::fromArray(...)),
        );
    }

    /**
     * Whether the input id matched a Sumble team.
     */
    public function matched(): bool
    {
        return $this->teamId !== null;
    }
}

<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\Teams;

use LaravelGtm\SumbleSdk\Responses\Concerns\HydratesData;

/**
 * A matched feature behind a {@see TeamMembershipConfidence}.
 */
final readonly class TeamMembershipFeature
{
    use HydratesData;

    /**
     * @param  string  $matchType  'team', 'job_function', 'technology', 'location', or 'embedding'.
     * @param  float  $score  Share of the match score attributable to this feature.
     */
    public function __construct(
        public string $matchType,
        public ?string $name,
        public ?string $slug,
        public bool $isParent,
        public float $score,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            matchType: (string) ($data['match_type'] ?? ''),
            name: self::stringOrNull($data, 'name'),
            slug: self::stringOrNull($data, 'slug'),
            isParent: (bool) ($data['is_parent'] ?? false),
            score: (float) ($data['score'] ?? 0),
        );
    }
}

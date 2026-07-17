<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\Teams;

use LaravelGtm\SumbleSdk\Responses\Concerns\HydratesData;

/**
 * How strongly a person relates to a team, based on shared team,
 * job-function, technology, location and title-embedding signals. Unrelated
 * to the ICP-based team `score` attribute.
 */
final readonly class TeamMembershipConfidence
{
    use HydratesData;

    /**
     * @param  list<TeamMembershipFeature>  $matchedFeatures
     */
    public function __construct(
        public float $score,
        public array $matchedFeatures,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            score: (float) ($data['score'] ?? 0),
            matchedFeatures: self::mapObjects($data['matched_features'] ?? null, TeamMembershipFeature::fromArray(...)),
        );
    }
}

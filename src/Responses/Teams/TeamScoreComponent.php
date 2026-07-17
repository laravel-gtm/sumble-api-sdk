<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\Teams;

use LaravelGtm\SumbleSdk\Responses\Concerns\HydratesData;

/**
 * A matched feature behind a {@see TeamScore}.
 */
final readonly class TeamScoreComponent
{
    use HydratesData;

    /**
     * @param  float  $contribution  Points of the 0-100 score attributable to this feature.
     */
    public function __construct(
        public ?string $name,
        public ?string $slug,
        public string $matchType,
        public float $contribution,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            name: self::stringOrNull($data, 'name'),
            slug: self::stringOrNull($data, 'slug'),
            matchType: (string) ($data['match_type'] ?? ''),
            contribution: (float) ($data['contribution'] ?? 0),
        );
    }
}

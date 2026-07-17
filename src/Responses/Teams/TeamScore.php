<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\Teams;

use LaravelGtm\SumbleSdk\Responses\Concerns\HydratesData;

/**
 * Sumble team score against your ICP, 0-100, with a qualitative fit bucket
 * and per-feature contribution breakdown.
 */
final readonly class TeamScore
{
    use HydratesData;

    /**
     * @param  string|null  $fit  Qualitative fit bucket (e.g. 'Great', 'Good', 'Possible').
     * @param  list<TeamScoreComponent>  $components  Highest contribution first.
     */
    public function __construct(
        public float $value,
        public ?string $fit,
        public array $components,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            value: (float) ($data['value'] ?? 0),
            fit: self::stringOrNull($data, 'fit'),
            components: self::mapObjects($data['components'] ?? null, TeamScoreComponent::fromArray(...)),
        );
    }
}

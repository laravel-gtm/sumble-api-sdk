<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\People;

use LaravelGtm\SumbleSdk\Responses\Concerns\HydratesData;

/**
 * A matched feature behind a {@see RelatedPersonConfidence}.
 */
final readonly class RelatedPersonConfidenceFeature
{
    use HydratesData;

    /**
     * @param  string  $matchType  'technology', 'job_function', 'team', 'location', or 'title_similarity'.
     * @param  string  $name  The matched feature's name; for title_similarity, the related person's own job title.
     * @param  string|null  $slug  Null for location and title_similarity matches.
     * @param  float  $contribution  Share of the confidence score attributable to this feature.
     */
    public function __construct(
        public string $matchType,
        public string $name,
        public ?string $slug,
        public float $contribution,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            matchType: (string) ($data['match_type'] ?? ''),
            name: (string) ($data['name'] ?? ''),
            slug: self::stringOrNull($data, 'slug'),
            contribution: (float) ($data['contribution'] ?? 0),
        );
    }
}

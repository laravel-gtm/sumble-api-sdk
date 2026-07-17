<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\People;

/**
 * A matched technology or job function behind a {@see PersonScore}.
 */
final readonly class PersonScoreFeature
{
    /**
     * @param  string  $matchType  'technology' or 'job_function'.
     * @param  float  $contribution  Points of the 0-100 score attributable to this feature.
     */
    public function __construct(
        public string $name,
        public string $slug,
        public string $matchType,
        public float $contribution,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            name: (string) ($data['name'] ?? ''),
            slug: (string) ($data['slug'] ?? ''),
            matchType: (string) ($data['match_type'] ?? ''),
            contribution: (float) ($data['contribution'] ?? 0),
        );
    }
}

<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\People;

use LaravelGtm\SumbleSdk\Responses\Concerns\HydratesData;

/**
 * Why a related person was returned: confidence score (0-1) with per-category
 * and per-feature breakdowns. Measures similarity on shared features —
 * unrelated to the ICP-based `person_score` attribute.
 */
final readonly class RelatedPersonConfidence
{
    use HydratesData;

    /**
     * @param  list<RelatedPersonConfidenceFeature>  $matchedFeatures  Highest contribution first.
     */
    public function __construct(
        public float $score,
        public float $technologyContribution,
        public float $jobFunctionContribution,
        public float $teamContribution,
        public float $locationContribution,
        public float $titleSimilarityContribution,
        public array $matchedFeatures,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            score: (float) ($data['score'] ?? 0),
            technologyContribution: (float) ($data['technology_contribution'] ?? 0),
            jobFunctionContribution: (float) ($data['job_function_contribution'] ?? 0),
            teamContribution: (float) ($data['team_contribution'] ?? 0),
            locationContribution: (float) ($data['location_contribution'] ?? 0),
            titleSimilarityContribution: (float) ($data['title_similarity_contribution'] ?? 0),
            matchedFeatures: self::mapObjects($data['matched_features'] ?? null, RelatedPersonConfidenceFeature::fromArray(...)),
        );
    }
}

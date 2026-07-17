<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\People;

use LaravelGtm\SumbleSdk\Responses\Concerns\HydratesData;

/**
 * How well a person matches your ideal customer profile (ICP), 0-100, with a
 * per-feature contribution breakdown.
 */
final readonly class PersonScore
{
    use HydratesData;

    /**
     * @param  list<PersonScoreFeature>  $matchedFeatures  Highest contribution first.
     */
    public function __construct(
        public float $value,
        public float $skillContribution,
        public float $jobFunctionContribution,
        public float $seniorityContribution,
        public array $matchedFeatures,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            value: (float) ($data['value'] ?? 0),
            skillContribution: (float) ($data['skill_contribution'] ?? 0),
            jobFunctionContribution: (float) ($data['job_function_contribution'] ?? 0),
            seniorityContribution: (float) ($data['seniority_contribution'] ?? 0),
            matchedFeatures: self::mapObjects($data['matched_features'] ?? null, PersonScoreFeature::fromArray(...)),
        );
    }
}

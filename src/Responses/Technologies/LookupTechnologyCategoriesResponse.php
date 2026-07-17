<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\Technologies;

use LaravelGtm\SumbleSdk\Responses\Concerns\HydratesData;

/**
 * Response from `POST /technologies/categories/lookup`: one result per input,
 * in input order, pairing the original input with the matched category (or
 * null).
 */
final readonly class LookupTechnologyCategoriesResponse
{
    use HydratesData;

    /**
     * @param  list<TechnologyCategoryLookupResult>  $results
     */
    public function __construct(
        public string $id,
        public int $creditsUsed,
        public int $creditsRemaining,
        public int $matchedCount,
        public array $results,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) ($data['id'] ?? ''),
            creditsUsed: (int) ($data['credits_used'] ?? 0),
            creditsRemaining: (int) ($data['credits_remaining'] ?? 0),
            matchedCount: (int) ($data['matched_count'] ?? 0),
            results: self::mapObjects($data['results'] ?? null, TechnologyCategoryLookupResult::fromArray(...)),
        );
    }
}

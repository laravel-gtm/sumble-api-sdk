<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\Technologies;

use LaravelGtm\SumbleSdk\Responses\Concerns\HydratesData;

/**
 * Response from `POST /technologies/find`: up to 50 technologies matching the
 * query, ranked by exact-name match first and then by how many organizations
 * mention them. `totalCount` may exceed the rows returned.
 */
final readonly class FindTechnologiesResponse
{
    use HydratesData;

    /**
     * @param  list<TechnologyMatch>  $technologies
     */
    public function __construct(
        public string $id,
        public int $creditsUsed,
        public int $creditsRemaining,
        public array $technologies,
        public int $totalCount,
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
            technologies: self::mapObjects($data['technologies'] ?? null, TechnologyMatch::fromArray(...)),
            totalCount: (int) ($data['total_count'] ?? 0),
        );
    }
}

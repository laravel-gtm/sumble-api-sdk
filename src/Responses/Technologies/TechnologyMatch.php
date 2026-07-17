<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\Technologies;

/**
 * A technology from the catalog search. The `slug` is the canonical
 * identifier accepted by other endpoints; `count` is the number of
 * organizations that mention it.
 */
final readonly class TechnologyMatch
{
    public function __construct(
        public string $slug,
        public string $name,
        public int $count,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            slug: (string) ($data['slug'] ?? ''),
            name: (string) ($data['name'] ?? ''),
            count: (int) ($data['count'] ?? 0),
        );
    }
}

<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\Technologies;

use LaravelGtm\SumbleSdk\Responses\Concerns\HydratesData;

/**
 * A canonical Sumble technology with the categories it belongs to.
 */
final readonly class TechnologyDetails
{
    use HydratesData;

    /**
     * @param  list<TechnologyCategoryRef>  $categories
     */
    public function __construct(
        public int $id,
        public string $slug,
        public string $name,
        public array $categories,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            slug: (string) ($data['slug'] ?? ''),
            name: (string) ($data['name'] ?? ''),
            categories: self::mapObjects($data['categories'] ?? null, TechnologyCategoryRef::fromArray(...)),
        );
    }
}

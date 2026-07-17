<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\Technologies;

use LaravelGtm\SumbleSdk\Responses\Concerns\HydratesData;

/**
 * A canonical Sumble technology category and the technologies it contains,
 * ordered by how frequently they appear in job postings.
 */
final readonly class TechnologyCategoryDetails
{
    use HydratesData;

    /**
     * @param  list<CategoryTechnology>  $technologies
     */
    public function __construct(
        public string $slug,
        public string $name,
        public string $nameShort,
        public array $technologies,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            slug: (string) ($data['slug'] ?? ''),
            name: (string) ($data['name'] ?? ''),
            nameShort: (string) ($data['name_short'] ?? ''),
            technologies: self::mapObjects($data['technologies'] ?? null, CategoryTechnology::fromArray(...)),
        );
    }
}

<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\Technologies;

/**
 * A technology category reference (slug, name, short name).
 */
final readonly class TechnologyCategoryRef
{
    public function __construct(
        public string $slug,
        public string $name,
        public string $nameShort,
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
        );
    }
}

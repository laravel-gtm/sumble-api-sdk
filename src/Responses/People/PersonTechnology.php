<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\People;

/**
 * A technology from a person's LinkedIn skills, normalized to Sumble's
 * catalog. The slug can be used in advanced query filters
 * (`technology EQ '<slug>'`).
 */
final readonly class PersonTechnology
{
    public function __construct(
        public string $name,
        public string $slug,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            name: (string) ($data['name'] ?? ''),
            slug: (string) ($data['slug'] ?? ''),
        );
    }
}

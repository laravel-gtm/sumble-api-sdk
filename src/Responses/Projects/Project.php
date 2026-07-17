<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\Projects;

/**
 * A canonical Sumble project.
 */
final readonly class Project
{
    public function __construct(
        public int $id,
        public string $slug,
        public string $name,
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
        );
    }
}

<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\Jobs;

/**
 * A canonical Sumble job function resolved from a job title.
 */
final readonly class MatchedJobFunction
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

<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses;

/**
 * The organization a people search resolved to.
 */
final readonly class MatchedOrganization
{
    public function __construct(
        public int $id,
        public string $slug,
        public string $name,
        public string $domain,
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
            domain: (string) ($data['domain'] ?? ''),
        );
    }
}

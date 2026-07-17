<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\Lists;

/**
 * A newly created (organization or contact) list. Use `id` to add entries.
 */
final readonly class CreatedList
{
    public function __construct(
        public int $id,
        public string $name,
        public string $url,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            name: (string) ($data['name'] ?? ''),
            url: (string) ($data['url'] ?? ''),
        );
    }
}

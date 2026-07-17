<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\Lists;

/**
 * A saved contact (people) list.
 */
final readonly class ContactListSummary
{
    public function __construct(
        public int $id,
        public string $name,
        public int $peopleCount,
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
            peopleCount: (int) ($data['people_count'] ?? 0),
            url: (string) ($data['url'] ?? ''),
        );
    }
}

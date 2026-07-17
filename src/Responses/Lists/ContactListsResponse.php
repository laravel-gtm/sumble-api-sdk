<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\Lists;

use LaravelGtm\SumbleSdk\Responses\Concerns\HydratesData;

/**
 * Response from `GET /contact-lists`.
 */
final readonly class ContactListsResponse
{
    use HydratesData;

    /**
     * @param  list<ContactListSummary>  $contactLists
     */
    public function __construct(
        public string $id,
        public int $creditsUsed,
        public int $creditsRemaining,
        public array $contactLists,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) ($data['id'] ?? ''),
            creditsUsed: (int) ($data['credits_used'] ?? 0),
            creditsRemaining: (int) ($data['credits_remaining'] ?? 0),
            contactLists: self::mapObjects($data['contact_lists'] ?? null, ContactListSummary::fromArray(...)),
        );
    }
}

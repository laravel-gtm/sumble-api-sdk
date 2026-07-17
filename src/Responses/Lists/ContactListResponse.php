<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\Lists;

use LaravelGtm\SumbleSdk\Responses\Concerns\HydratesData;

/**
 * Response from `GET /contact-lists/{list_id}`: the list and the people
 * currently in it, with enriched profile data.
 */
final readonly class ContactListResponse
{
    use HydratesData;

    /**
     * @param  list<ContactListPerson>  $people
     */
    public function __construct(
        public string $id,
        public int $creditsUsed,
        public int $creditsRemaining,
        public ContactListSummary $listInfo,
        public array $people,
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
            listInfo: ContactListSummary::fromArray(self::nestedOrNull($data, 'list_info') ?? []),
            people: self::mapObjects($data['people'] ?? null, ContactListPerson::fromArray(...)),
        );
    }
}

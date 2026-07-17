<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\Lists;

use LaravelGtm\SumbleSdk\Responses\Concerns\HydratesData;

/**
 * Response from `GET /organization-lists`.
 */
final readonly class OrganizationListsResponse
{
    use HydratesData;

    /**
     * @param  list<OrganizationListSummary>  $organizationLists
     */
    public function __construct(
        public string $id,
        public int $creditsUsed,
        public int $creditsRemaining,
        public array $organizationLists,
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
            organizationLists: self::mapObjects($data['organization_lists'] ?? null, OrganizationListSummary::fromArray(...)),
        );
    }
}

<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\Lists;

use LaravelGtm\SumbleSdk\Responses\Concerns\HydratesData;

/**
 * Response from `GET /organization-lists/{list_id}`: the list and the
 * organizations currently in it.
 */
final readonly class OrganizationListResponse
{
    use HydratesData;

    /**
     * @param  list<OrganizationListOrganization>  $organizations
     */
    public function __construct(
        public string $id,
        public int $creditsUsed,
        public int $creditsRemaining,
        public OrganizationListSummary $listInfo,
        public array $organizations,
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
            listInfo: OrganizationListSummary::fromArray(self::nestedOrNull($data, 'list_info') ?? []),
            organizations: self::mapObjects($data['organizations'] ?? null, OrganizationListOrganization::fromArray(...)),
        );
    }
}

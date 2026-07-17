<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\ValueObjects;

use InvalidArgumentException;

/**
 * Filter for `/people` search mode. People queries are organization-scoped:
 * provide `organizationIds` and/or `organizationListId`, optionally narrowed
 * by an advanced `query` (job functions, technologies, job levels,
 * locations, ...).
 */
final readonly class PeopleFilter
{
    /**
     * @param  list<int>|null  $organizationIds  Sumble organization ids to search within (1–1000).
     * @param  int|null  $organizationListId  Saved organization list id; combined with `organizationIds` when both are provided.
     * @param  string|null  $query  Advanced query narrowing the people returned.
     */
    public function __construct(
        public ?array $organizationIds = null,
        public ?int $organizationListId = null,
        public ?string $query = null,
    ) {
        if ($organizationIds === null && $organizationListId === null) {
            throw new InvalidArgumentException('Provide organizationIds and/or organizationListId.');
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];

        if ($this->organizationIds !== null) {
            $data['organization_ids'] = $this->organizationIds;
        }

        if ($this->organizationListId !== null) {
            $data['organization_list_id'] = $this->organizationListId;
        }

        if ($this->query !== null) {
            $data['query'] = ['query' => $this->query];
        }

        return $data;
    }
}

<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\ValueObjects;

use InvalidArgumentException;

/**
 * Filter for `/jobs` search mode: organization ids, a saved organization list,
 * and/or an advanced `query` (technologies, technology categories, job
 * functions, countries, hiring period, ...). A query on its own searches the
 * whole corpus.
 */
final readonly class JobsFilter
{
    /**
     * @param  list<int>|null  $organizationIds  Sumble organization ids to scope the search to (1–1000). Unknown ids simply match no jobs.
     * @param  int|null  $organizationListId  Saved organization list id; combined with `organizationIds` when both are provided.
     * @param  string|null  $query  Advanced query narrowing the jobs returned.
     */
    public function __construct(
        public ?array $organizationIds = null,
        public ?int $organizationListId = null,
        public ?string $query = null,
    ) {
        if ($organizationIds === null && $organizationListId === null && $query === null) {
            throw new InvalidArgumentException('Provide at least one of organizationIds, organizationListId, or query.');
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

<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\ValueObjects;

use InvalidArgumentException;

/**
 * Filter for `/teams` search mode. Teams are returned for the listed
 * organizations only — there is no parent/subsidiary roll-up, so pass
 * subsidiary organization ids explicitly to include their teams.
 */
final readonly class TeamsFilter
{
    /**
     * @param  list<int>  $organizationIds  Sumble organization ids to search within (1–1000, required).
     * @param  string|null  $query  Advanced query narrowing the teams returned (technologies, technology categories, job functions, hiring period).
     * @param  string|null  $since  Only count activity (jobs_count, first/last activity) on or after this date (YYYY-MM-DD). The aggregated lists remain all-time.
     */
    public function __construct(
        public array $organizationIds,
        public ?string $query = null,
        public ?string $since = null,
    ) {
        if ($organizationIds === []) {
            throw new InvalidArgumentException('At least one organization id must be provided.');
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = ['organization_ids' => $this->organizationIds];

        if ($this->query !== null) {
            $data['query'] = ['query' => $this->query];
        }

        if ($this->since !== null) {
            $data['since'] = $this->since;
        }

        return $data;
    }
}

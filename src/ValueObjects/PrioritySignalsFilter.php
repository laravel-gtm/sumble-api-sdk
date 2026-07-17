<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\ValueObjects;

/**
 * Filter for `/signals/priority` search. All fields are optional; filters are
 * combined with AND, values inside each array with OR. Returns the most recent
 * 20 priority signals matching the filters (or simply the latest when empty).
 */
final readonly class PrioritySignalsFilter
{
    /**
     * @param  list<int>|null  $organizationIds
     * @param  list<int>|null  $personIds
     * @param  list<int>|null  $signalIds
     * @param  list<int>|null  $jobPostIds
     */
    public function __construct(
        public ?array $organizationIds = null,
        public ?array $personIds = null,
        public ?array $signalIds = null,
        public ?array $jobPostIds = null,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];

        if ($this->organizationIds !== null) {
            $data['organization_ids'] = $this->organizationIds;
        }

        if ($this->personIds !== null) {
            $data['person_ids'] = $this->personIds;
        }

        if ($this->signalIds !== null) {
            $data['signal_ids'] = $this->signalIds;
        }

        if ($this->jobPostIds !== null) {
            $data['job_post_ids'] = $this->jobPostIds;
        }

        return $data;
    }
}
